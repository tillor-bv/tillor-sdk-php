<?php

declare(strict_types=1);

namespace Tillor;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware as GuzzleMiddleware;
use GuzzleHttp\Utils as GuzzleUtils;
use Microsoft\Kiota\Abstractions\Authentication\AnonymousAuthenticationProvider;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeFactoryRegistry;
use Microsoft\Kiota\Bundle\DefaultRequestAdapter;
use Microsoft\Kiota\Http\Middleware\KiotaMiddleware;
use Microsoft\Kiota\Serialization\Form\FormParseNodeFactory;
use Microsoft\Kiota\Serialization\Text\TextParseNodeFactory;
use Psr\Http\Message\RequestInterface;
use Tillor\Internal\ClientContext;
use Tillor\Internal\Credentials;
use Tillor\Internal\JsonParseNodeFactory;
use Tillor\Internal\RequestContext;
use Tillor\Internal\TillorMiddleware;
use Tillor\Resources\TillorResources;

/**
 * The Tillor API client.
 *
 *     $tillor = new Tillor(['apiKey' => getenv('TILLOR_API_KEY'), 'organization' => 'camping-de-wilg']);
 *     $page = $tillor->customers->page(['search' => 'Peeters']);
 *
 * One client holds one connection pool; organization() returns a client for another
 * organization (and, optionally, other credentials) that shares it.
 */
class Tillor extends TillorResources
{
    public const VERSION = '0.4.0';

    public const DEFAULT_BASE_URL = 'https://api.tillor.eu';

    /**
     * @param array{
     *     apiKey?: string,
     *     accessToken?: string,
     *     credentials?: callable(?string $organizationId, bool $forceRefresh): (AccessToken|string),
     *     organization?: string,
     *     baseUrl?: string,
     *     timeout?: float,
     *     retry?: array{maxRetries?: int, baseDelay?: float, maxDelay?: float, maxRetryAfter?: float},
     *     hooks?: array{onRequest?: callable(array): void, onResponse?: callable(array): void, onRetry?: callable(array): void, onError?: callable(array): void},
     *     appInfo?: string,
     *     handler?: callable,
     *     sleep?: callable(float): void,
     * } $options apiKey, accessToken or credentials (a callback per organization);
     *     organization is an id or a slug; timeout and retry delays are in seconds;
     *     handler replaces Guzzle's HTTP handler (proxies, tests).
     */
    public function __construct(array $options = [])
    {
        $known = ['apiKey', 'accessToken', 'credentials', 'organization', 'baseUrl', 'timeout', 'retry', 'hooks', 'appInfo', 'handler', 'sleep'];
        $unknown = array_diff(array_keys($options), $known);
        if ($unknown) {
            throw new TillorConfigurationException('Unknown option(s): ' . implode(', ', $unknown));
        }
        $retry = ($options['retry'] ?? []) + ['maxRetries' => 3, 'baseDelay' => 0.5, 'maxDelay' => 30.0, 'maxRetryAfter' => 60.0];
        $userAgent = 'tillor-sdk-php/' . self::VERSION . ' php/' . PHP_VERSION . (isset($options['appInfo']) ? ' ' . $options['appInfo'] : '');
        $sleep = isset($options['sleep']) ? \Closure::fromCallable($options['sleep']) : static function (float $seconds): void {
            if ($seconds > 0) {
                usleep((int) round($seconds * 1_000_000));
            }
        };

        $baseUrl = self::normalizeBaseUrl($options['baseUrl'] ?? self::DEFAULT_BASE_URL);
        // Redirects wrap the Tillor middleware, so every hop is checked and only the API host gets credentials.
        $stack = new HandlerStack($options['handler'] ?? GuzzleUtils::chooseHandler());
        $stack->push(KiotaMiddleware::parameterNamesDecoding(), 'kiotaParameterNamesDecoding');
        $stack->push(KiotaMiddleware::headersInspection(), 'kiotaHeadersInspection');
        // An operation that returns its redirect's URL turns Guzzle's redirects off for that request.
        $stack->push(static fn (callable $next) => static function (RequestInterface $request, array $options) use ($next) {
            $context = $options[RequestContext::class] ?? null;
            if ($context instanceof RequestContext && !$context->followRedirects) {
                $options['allow_redirects'] = false;
            }
            return $next($request, $options);
        }, 'tillorRedirects');
        $stack->push(GuzzleMiddleware::redirect(), 'redirect');
        $stack->push(new TillorMiddleware((float) ($options['timeout'] ?? 30.0), $retry, $userAgent, $options['hooks'] ?? [], $sleep, TillorMiddleware::origin($baseUrl)), 'tillor');

        $parsers = new ParseNodeFactoryRegistry();
        foreach ([new JsonParseNodeFactory(), new TextParseNodeFactory(), new FormParseNodeFactory()] as $factory) {
            $parsers->contentTypeAssociatedFactories[$factory->getValidContentType()] = $factory;
        }
        $adapter = new DefaultRequestAdapter(new AnonymousAuthenticationProvider(), $parsers, null, new Client(['handler' => $stack, 'http_errors' => false]));
        $adapter->setBaseUrl($baseUrl);

        $credentials = Credentials::from($options);
        if ($credentials->isEmpty()) {
            throw new TillorConfigurationException('Pass apiKey, accessToken or credentials to new Tillor().');
        }
        parent::__construct(new ClientContext($adapter, $options['organization'] ?? null, $credentials));
    }

    /**
     * A client for one organization that shares this client's connection pool. Without
     * credentials it keeps this client's; pass apiKey, accessToken or credentials to act as that
     * organization's own grant (OAuth access token per tenant).
     *
     * @param string $organization Organization id or slug.
     * @param array{apiKey?: string, accessToken?: string, credentials?: callable(?string, bool): (AccessToken|string)} $credentials
     */
    public function organization(string $organization, array $credentials = []): static
    {
        if ($organization === '') {
            throw new TillorConfigurationException('organization() needs an id or a slug.');
        }
        $unknown = array_diff(array_keys($credentials), ['apiKey', 'accessToken', 'credentials']);
        if ($unknown) {
            throw new TillorConfigurationException('Unknown option(s): ' . implode(', ', $unknown));
        }
        $client = (new \ReflectionClass(static::class))->newInstanceWithoutConstructor();
        $client->init($this->ctx->withOrganization($organization, Credentials::from($credentials, $this->ctx->credentials)));
        return $client;
    }

    /** The organization this client is scoped to, if any. */
    public function organizationId(): ?string
    {
        return $this->ctx->organizationId;
    }

    private function init(ClientContext $ctx): void
    {
        parent::__construct($ctx);
    }

    /**
     * @internal The API root as given, without a trailing slash; only the bare tillor.eu site gets the /api it
     *     serves the API under.
     */
    public static function normalizeBaseUrl(string $baseUrl): string
    {
        $parts = parse_url($baseUrl);
        if ($parts === false || !in_array($parts['scheme'] ?? '', ['http', 'https'], true) || !isset($parts['host']) || isset($parts['query']) || isset($parts['fragment'])) {
            throw new TillorConfigurationException("baseUrl must be an http(s) URL without query or fragment, like https://api.tillor.eu; got {$baseUrl}");
        }
        $base = rtrim($baseUrl, '/');
        $path = rtrim($parts['path'] ?? '', '/');
        return $path === '' && in_array(strtolower($parts['host']), ['tillor.eu', 'www.tillor.eu'], true) ? $base . '/api' : $base;
    }
}
