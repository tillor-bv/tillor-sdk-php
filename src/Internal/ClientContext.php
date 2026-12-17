<?php

declare(strict_types=1);

namespace Tillor\Internal;

use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use GuzzleHttp\Psr7\Utils;
use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Kiota\Abstractions\Enum;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Http\Middleware\Options\HeadersInspectionHandlerOption;
use Tillor\FileInput;
use Tillor\Page;
use Tillor\PageIterator;
use Tillor\RequestOptions;
use Tillor\TillorApiException;
use Tillor\TillorConfigurationException;
use Tillor\TillorConnectionException;
use Tillor\TillorException;
use Tillor\TillorUnexpectedResponseException;

/** @internal What a client instance shares with its resources: transport, organization, credentials. */
final class ClientContext
{
    /**
     * @param string|null $configurationError Why the client cannot send (a malformed baseUrl): thrown by the
     *     first request instead of by the constructor, so building the client never fails on it.
     */
    public function __construct(
        public readonly RequestAdapter $adapter,
        public readonly ?string $organizationId,
        public readonly Credentials $credentials,
        public readonly ?string $configurationError = null,
    ) {
    }

    public function withOrganization(string $organizationId, Credentials $credentials): self
    {
        return new self($this->adapter, $organizationId, $credentials, $this->configurationError);
    }

    /**
     * Sends a request the API answers with a redirect; the file at its Location comes back (Guzzle follows it).
     *
     * @param array<array-key, array{class-string, string}> $errorMappings
     * @return \Http\Promise\Promise<\Psr\Http\Message\StreamInterface>
     */
    public function file(RequestInformation $info, array $errorMappings): \Http\Promise\Promise
    {
        return $this->adapter->sendPrimitiveAsync($info, \Psr\Http\Message\StreamInterface::class, $errorMappings)
            ->then(static fn ($stream) => $stream ?? Utils::streamFor(''));
    }

    /**
     * Sends the request without following its redirect and resolves to the URL it points at (a page for a
     * browser). An error status throws as usual; an answer without a redirect throws too.
     *
     * @param array<array-key, array{class-string, string}> $errorMappings
     * @return \Http\Promise\Promise<string>
     */
    public function location(RequestInformation $info, array $errorMappings): \Http\Promise\Promise
    {
        $context = $info->getRequestOptions()[RequestContext::class] ?? null;
        if ($context instanceof RequestContext) {
            $info->addRequestOptions($context->withoutRedirects());
        }
        $headers = new HeadersInspectionHandlerOption(true);
        $info->addRequestOptions($headers);
        return $this->adapter->sendNoContentAsync($info, $errorMappings)->then(static function () use ($headers, $info): string {
            $location = array_values(array_filter($headers->getResponseHeaders()->get('Location'), static fn ($v) => $v !== ''))[0] ?? null;
            if ($location === null) {
                throw new ApiException('The API answered without the redirect this operation returns.');
            }
            // The adapter has set the base URL on the request by now.
            return (string) UriResolver::resolve(new Uri($info->getUri()), new Uri($location));
        });
    }

    /**
     * @param list<string> $values
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $request
     */
    public function send(Operation $op, array $values, \Closure $build, \Closure $run, string $configClass, array $query, RequestOptions|array|null $request): mixed
    {
        return $this->execute($op, $values, $build, $run, $configClass, $query, RequestOptions::from($request), null);
    }

    /**
     * @param list<string> $values
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $request
     * @return Page<mixed>
     */
    public function page(Operation $op, array $values, \Closure $build, \Closure $run, string $configClass, array $query, RequestOptions|array|null $request): Page
    {
        $options = RequestOptions::from($request);
        $load = function (?int $page) use (&$load, $op, $values, $build, $run, $configClass, $query, $options): Page {
            $result = $this->execute($op, $values, $build, $run, $configClass, $query, $options, $page, $context);
            $items = $result !== null && method_exists($result, 'getItems') ? $result->getItems() : null;
            if (!is_array($items)) {
                // A list without items is not an empty list: say so instead of yielding nothing.
                $response = $context->response;
                throw new TillorUnexpectedResponseException(
                    TillorApiException::describe(sprintf('Tillor API returned HTTP %d without the items of a list (%s)', $response?->getStatusCode() ?? 0, $op->key), $response),
                    $response?->getStatusCode() ?? 0,
                    organizationId: $context->organizationId,
                    headers: $response?->getHeaders() ?? [],
                    rawBody: TillorApiException::bodyOf($response),
                );
            }
            $meta = method_exists($result, 'getMeta') ? $result->getMeta() : null;
            $int = static fn (string $getter): ?int => $meta !== null && method_exists($meta, $getter) && $meta->$getter() !== null ? (int) $meta->$getter() : null;
            $bool = static fn (string $getter): ?bool => $meta !== null && method_exists($meta, $getter) ? $meta->$getter() : null;
            return new Page(
                array_values($items),
                $int('getPage'),
                $int('getLimit'),
                $int('getTotal'),
                $int('getPageCount'),
                $bool('getHasNextPage'),
                $bool('getHasPreviousPage'),
                $int('getNextPage'),
                $int('getPreviousPage'),
                \Closure::fromCallable($load),
                $result instanceof Parsable ? $result : null,
            );
        };
        return $load(null);
    }

    /**
     * @param list<string> $values
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $request
     * @return PageIterator<mixed>
     */
    public function iterate(Operation $op, array $values, \Closure $build, \Closure $run, string $configClass, array $query, RequestOptions|array|null $request): PageIterator
    {
        return new PageIterator(fn () => $this->page($op, $values, $build, $run, $configClass, $query, $request));
    }

    /**
     * A model goes out as the model serializes. A plain array goes out as the caller wrote it: JSON-encoded as
     * is, so a field the caller left out stays out (the server applies its own default), key order stays and
     * `25.0` stays `25.0`. The returned instance only stands in for the array; it is never serialized itself.
     *
     * @template T of Parsable
     * @param T|array<string, mixed> $body
     * @param class-string<T> $class
     * @return T
     */
    public function body(Parsable|array $body, string $class): Parsable
    {
        if ($body instanceof Parsable) {
            return $body;
        }
        $model = (new \ReflectionClass($class))->newInstanceWithoutConstructor();
        if (!$model instanceof Parsable) {
            throw new TillorConfigurationException("Cannot send a body as {$class}.");
        }
        JsonBodyWriter::attach($model, $body);
        return $model;
    }

    /** @param array<string, mixed> $fields */
    public function multipart(array $fields): MultipartBody
    {
        $body = new MultipartBody();
        foreach ($fields as $name => $value) {
            foreach (is_array($value) && array_is_list($value) && ($value[0] ?? null) instanceof FileInput ? $value : [$value] as $part) {
                if ($part === null) {
                    continue;
                }
                $body->addField((string) $name, match (true) {
                    $part instanceof FileInput => $part,
                    is_bool($part) => $part ? 'true' : 'false',
                    is_scalar($part) => (string) $part,
                    $part instanceof \DateTimeInterface => $part->format(DATE_ATOM),
                    default => json_encode($part, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
                });
            }
        }
        return $body;
    }

    public function stream(mixed $body): \Psr\Http\Message\StreamInterface
    {
        return Utils::streamFor($body);
    }

    /**
     * @param list<string> $values
     * @param array<string, mixed> $query
     * @param-out RequestContext $context The call's context, with the API's answer once it came.
     */
    private function execute(Operation $op, array $values, \Closure $build, \Closure $run, string $configClass, array $query, RequestOptions $options, ?int $page, ?RequestContext &$context = null): mixed
    {
        if ($this->configurationError !== null) {
            throw new TillorConfigurationException($this->configurationError);
        }
        $organizationId = $this->organizationFor($op, $options);
        $path = [];
        foreach ($op->pathPlaceholders as $i => $placeholder) {
            if (($values[$i] ?? '') === '') {
                throw new TillorConfigurationException("{$op->key}: path parameter {$placeholder} is empty");
            }
            $path[$placeholder] = $values[$i];
        }
        if ($op->organizationPlaceholder !== null) {
            $path[$op->organizationPlaceholder] = $organizationId;
        }
        $headers = $options->headers;
        if ($options->idempotencyKey !== null) {
            $headers['Idempotency-Key'] = $options->idempotencyKey;
        }
        if ($page !== null) {
            $query['page'] = $page;
        }
        $context = new RequestContext(
            $organizationId,
            $op->idempotent || $options->idempotencyKey !== null,
            $this->credentials,
            $options->timeout,
            $options->maxRetries,
            $headers,
            self::queryString($op, $query),
            true,
            $options->connectTimeout,
        );
        $config = new $configClass(null, [$context]);
        try {
            return $run($build($this->adapter, $path), $config)->wait();
        } catch (TillorException $e) {
            throw $e;
        } catch (ApiException $e) {
            throw TillorApiException::fromKiota($e, $organizationId, self::answered($context, $e->getResponseStatusCode()));
        } catch (TransferException $e) {
            throw new TillorConnectionException("{$op->method} {$op->key}: {$e->getMessage()}", $organizationId, false, $e);
        } catch (\Throwable $e) {
            // Kiota could not read an error body (HTML from a proxy, a content type it has no parser for).
            $response = self::answered($context, null);
            if ($response === null || $response->getStatusCode() < 400) {
                throw $e;
            }
            throw TillorApiException::fromResponse($response, $organizationId, $e);
        }
    }

    /** The API's answer this call got, if it is the one with $status (a redirect target's answer is not kept). */
    private static function answered(RequestContext $context, ?int $status): ?\Psr\Http\Message\ResponseInterface
    {
        $response = $context->response;
        return $response !== null && ($status === null || $status === $response->getStatusCode()) ? $response : null;
    }

    private function organizationFor(Operation $op, RequestOptions $options): ?string
    {
        if (!$op->orgScoped) {
            return null;
        }
        $organizationId = $options->organization ?? $this->organizationId;
        if ($organizationId === null || $organizationId === '') {
            throw new TillorConfigurationException(
                "{$op->key} needs an organization. Pass 'organization' => '<id or slug>' to new Tillor(), call \$tillor->organization('<id or slug>'), or pass ['organization' => ...] in the request options.",
            );
        }
        return $organizationId;
    }

    /**
     * Writes the query string the way the API reads it (bracket notation): `metadata[externalShiftId]=s1`,
     * `status[in][0]=A&status[in][1]=B`, `include=a&include=b`. A value that cannot be written fails;
     * nothing is dropped.
     *
     * @param array<array-key, mixed> $query
     */
    public static function queryString(Operation $op, array $query): string
    {
        $pairs = [];
        foreach ($query as $name => $value) {
            $name = (string) $name;
            if (!array_key_exists($name, $op->queryParameters)) {
                $known = $op->queryParameters === [] ? 'none' : implode(', ', array_keys($op->queryParameters));
                throw new TillorConfigurationException("{$op->key}: unknown query parameter '{$name}' (known: {$known})");
            }
            // An empty object-only filter means "no filter"; an empty include/fields list asks for nothing extra.
            // An empty filter list still throws, because leaving a filter out widens the result.
            if ($value === [] && ($op->queryParameters[$name] || in_array($name, ['include', 'fields'], true))) {
                continue;
            }
            self::queryPairs($op, $name, $name, $value, true, $pairs);
        }
        return implode('&', $pairs);
    }

    /** @param list<string> $pairs */
    private static function queryPairs(Operation $op, string $param, string $key, mixed $value, bool $top, array &$pairs): void
    {
        if (is_array($value)) {
            if ($value === []) {
                throw new TillorConfigurationException("{$op->key}: query parameter '{$key}' is an empty list, which a query string cannot express");
            }
            if (array_is_list($value)) {
                $scalars = $top && !array_filter($value, static fn ($v) => is_array($v));
                foreach ($value as $i => $item) {
                    self::queryPairs($op, $param, $scalars ? $key : "{$key}[{$i}]", $item, false, $pairs);
                }
                return;
            }
            foreach ($value as $k => $item) {
                $k = (string) $k;
                if ($k === '' || strpbrk($k, '[]') !== false) {
                    throw new TillorConfigurationException("{$op->key}: query parameter '{$key}' has a key '{$k}' that cannot be written in brackets");
                }
                self::queryPairs($op, $param, "{$key}[{$k}]", $item, false, $pairs);
            }
            return;
        }
        $text = match (true) {
            $value === null => 'null',
            is_bool($value) => $value ? 'true' : 'false',
            is_int($value), is_string($value) => (string) $value,
            is_float($value) => is_finite($value) ? self::number($value) : null,
            $value instanceof \DateTimeInterface => \DateTimeImmutable::createFromInterface($value)->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.v\Z'),
            $value instanceof \BackedEnum => (string) $value->value,
            $value instanceof Enum => (string) $value->value(),
            $value instanceof \Stringable => (string) $value,
            default => null,
        };
        if ($text === null) {
            $type = get_debug_type($value);
            throw new TillorConfigurationException("{$op->key}: query parameter '{$key}' cannot be written in a query string ({$type})");
        }
        $pairs[] = str_replace(['%5B', '%5D'], ['[', ']'], rawurlencode($key)) . '=' . rawurlencode($text);
    }

    private static function number(float $value): string
    {
        return json_encode($value, JSON_THROW_ON_ERROR);
    }
}
