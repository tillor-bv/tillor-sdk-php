<?php

declare(strict_types=1);

namespace Tillor\Internal;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Tillor\TillorConnectionException;
use Tillor\TillorException;

/**
 * @internal Auth, User-Agent, timeouts, retries with backoff and hooks, as one Guzzle middleware.
 * Holds no per-tenant state except the token cache, so one tenant's 429 never delays another.
 */
final class TillorMiddleware
{
    private const RETRY_STATUS = [429, 500, 502, 503, 504];

    private readonly TokenCache $tokens;

    /**
     * @param float|null $connectTimeout Seconds to connect per attempt; null leaves it to the HTTP handler.
     * @param array{maxRetries: int, baseDelay: float, maxDelay: float, maxRetryAfter: float} $retry Seconds.
     * @param array<string, callable> $hooks onRequest, onResponse, onRetry, onError; each gets an array event.
     * @param (\Closure(float): void) $sleep
     */
    public function __construct(
        private readonly float $timeout,
        private readonly ?float $connectTimeout,
        private readonly array $retry,
        private readonly string $userAgent,
        private readonly array $hooks,
        private readonly \Closure $sleep,
        private readonly string $apiOrigin,
    ) {
        $this->tokens = new TokenCache();
    }

    public function __invoke(callable $handler): \Closure
    {
        return function (RequestInterface $request, array $options) use ($handler): PromiseInterface {
            try {
                return Create::promiseFor($this->send($handler, $request, $options));
            } catch (\Throwable $e) {
                return Create::rejectionFor($e);
            }
        };
    }

    /** @param array<string, mixed> $options */
    private function send(callable $handler, RequestInterface $request, array $options): ResponseInterface
    {
        $ctx = $options[RequestContext::class] ?? null;
        unset($options[RequestContext::class]);
        $ctx = $ctx instanceof RequestContext ? $ctx : null;
        $method = strtoupper($request->getMethod());
        $url = (string) $request->getUri();
        $organizationId = $ctx?->organizationId;
        $maxRetries = $ctx?->retryable ? ($ctx->maxRetries ?? $this->retry['maxRetries']) : 0;
        $timeout = $ctx?->timeout ?? $this->timeout;
        $connectTimeout = $ctx?->connectTimeout ?? $this->connectTimeout;
        $sendOptions = ['timeout' => $timeout] + ($connectTimeout !== null ? ['connect_timeout' => $connectTimeout] : []) + $options;
        if (Concurrency::inCall()) {
            // Guzzle sends a synchronous request on its blocking handler; inside concurrently() it goes to the multi handler.
            unset($sendOptions['synchronous']);
        }
        $refreshed = false;
        // Credentials and caller headers go to the API only, never to a host a redirect points at.
        $trusted = self::origin($request->getUri()) === $this->apiOrigin;
        if ($trusted && $ctx !== null && $ctx->query !== '' && $request->getUri()->getQuery() === '') {
            $request = $request->withUri($request->getUri()->withQuery($ctx->query));
            $url = (string) $request->getUri();
        }

        for ($attempt = 0; ; $attempt++) {
            $event = ['method' => $method, 'url' => $url, 'organizationId' => $organizationId, 'attempt' => $attempt];
            $req = $request->withHeader('User-Agent', $this->userAgent);
            foreach ($trusted ? ($ctx?->headers ?? []) : [] as $name => $value) {
                $req = $req->withHeader($name, $value);
            }
            if ($ctx !== null && $trusted) {
                $req = $this->authenticate($req, $ctx, $refreshed);
            }
            if ($req->getBody()->isSeekable()) {
                $req->getBody()->rewind();
            }
            $this->hook('onRequest', $event);
            $started = microtime(true);
            try {
                $response = Concurrency::wait($handler($req, $sendOptions));
            } catch (TillorException $e) {
                throw $e;
            } catch (TransferException $e) {
                $timedOut = $this->isTimeout($e);
                if ($attempt < $maxRetries) {
                    $delay = $this->backoff($attempt);
                    $this->hook('onRetry', $event + ['delay' => $delay, 'reason' => $timedOut ? 'timeout' : 'network error']);
                    ($this->sleep)($delay);
                    continue;
                }
                $this->hook('onError', $event + ['error' => $e]);
                $reason = !$timedOut ? $e->getMessage() : ($connectTimeout !== null && $this->isConnectTimeout($e) ? sprintf('could not connect within %s s', $connectTimeout) : sprintf('timed out after %s s', $timeout));
                throw new TillorConnectionException("{$method} {$url}: {$reason}", $organizationId, $timedOut, $e);
            }
            $status = $response->getStatusCode();
            $this->hook('onResponse', $event + ['status' => $status, 'duration' => microtime(true) - $started]);

            if ($status === 401 && $trusted && $ctx?->credentials->provider !== null && !$refreshed) {
                $refreshed = true;
                $attempt--;
                continue;
            }
            if (in_array($status, self::RETRY_STATUS, true) && $attempt < $maxRetries) {
                $retryAfter = RetryAfter::parse($response->hasHeader('Retry-After') ? $response->getHeaderLine('Retry-After') : null);
                if ($retryAfter !== null && $retryAfter > $this->retry['maxRetryAfter']) {
                    return $this->finish($response, $trusted, $ctx);
                }
                $delay = $retryAfter ?? $this->backoff($attempt);
                $this->hook('onRetry', $event + ['delay' => $delay, 'reason' => "HTTP {$status}"]);
                ($this->sleep)($delay);
                continue;
            }
            return $this->finish($response, $trusted, $ctx);
        }
    }

    /**
     * Hands Kiota a body it can read: from the start (a handler may have read it already) and, when the API
     * left out the Content-Type of a JSON body, labelled as JSON. Kiota returns null for a body without a
     * Content-Type; TillorRequestAdapter refuses a body that is still unlabelled.
     */
    private function finish(ResponseInterface $response, bool $trusted, ?RequestContext $ctx): ResponseInterface
    {
        $body = $response->getBody();
        if ($body->isSeekable()) {
            $body->rewind();
        }
        if ($trusted && !$response->hasHeader('Content-Type') && $body->getSize() !== 0) {
            $contents = $body->getContents();
            $response = $response->withBody(\GuzzleHttp\Psr7\Utils::streamFor($contents));
            if ($contents !== '' && self::isJson($contents)) {
                $response = $response->withHeader('Content-Type', 'application/json');
            }
        }
        if ($ctx !== null && $trusted) {
            $ctx->response = $response;
        }
        return $response;
    }

    private static function isJson(string $text): bool
    {
        try {
            json_decode($text, false, 512, JSON_THROW_ON_ERROR);
            return true;
        } catch (\JsonException) {
            return false;
        }
    }

    private function isConnectTimeout(TransferException $e): bool
    {
        return stripos($e->getMessage(), 'Operation timed out') === false;
    }

    private function authenticate(RequestInterface $request, RequestContext $ctx, bool $forceRefresh): RequestInterface
    {
        $c = $ctx->credentials;
        if ($c->accessToken !== null) {
            return $request->withHeader('Authorization', "Bearer {$c->accessToken}");
        }
        if ($c->provider !== null) {
            return $request->withHeader('Authorization', 'Bearer ' . $this->tokens->get($c->provider, $ctx->organizationId, $forceRefresh));
        }
        if ($c->apiKey !== null) {
            return $request->withHeader('x-api-key', $c->apiKey);
        }
        return $request;
    }

    public static function origin(\Psr\Http\Message\UriInterface|string $uri): string
    {
        $uri = is_string($uri) ? new \GuzzleHttp\Psr7\Uri($uri) : $uri;
        $scheme = strtolower($uri->getScheme());
        $port = $uri->getPort() ?? ($scheme === 'https' ? 443 : 80);
        return $scheme . '://' . strtolower($uri->getHost()) . ':' . $port;
    }

    private function backoff(int $attempt): float
    {
        $cap = min($this->retry['maxDelay'], $this->retry['baseDelay'] * (2 ** $attempt));
        return $cap * (mt_rand() / mt_getrandmax());
    }

    private function isTimeout(TransferException $e): bool
    {
        $errno = $e instanceof ConnectException ? ($e->getHandlerContext()['errno'] ?? null) : null;
        return $errno === 28 || stripos($e->getMessage(), 'timed out') !== false;
    }

    /** @param array<string, mixed> $event */
    private function hook(string $name, array $event): void
    {
        $hook = $this->hooks[$name] ?? null;
        if ($hook === null) {
            return;
        }
        try {
            $hook($event);
        } catch (\Throwable) {
            // A failing hook must not fail the request.
        }
    }
}
