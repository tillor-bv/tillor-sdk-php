<?php

declare(strict_types=1);

namespace Tillor\Internal;

use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Psr7\Utils;
use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Kiota\Abstractions\Enum;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Tillor\FileInput;
use Tillor\Page;
use Tillor\PageIterator;
use Tillor\RequestOptions;
use Tillor\TillorApiException;
use Tillor\TillorConfigurationException;
use Tillor\TillorConnectionException;
use Tillor\TillorException;

/** @internal What a client instance shares with its resources: transport, organization, credentials. */
final class ClientContext
{
    /** @var array<class-string, array<string, array{0: string, 1: ?string, 2: bool}>> */
    private static array $queryMaps = [];

    public function __construct(
        public readonly RequestAdapter $adapter,
        public readonly ?string $organizationId,
        public readonly Credentials $credentials,
    ) {
    }

    public function withOrganization(string $organizationId, Credentials $credentials): self
    {
        return new self($this->adapter, $organizationId, $credentials);
    }

    /**
     * Sends a request the API answers with a redirect; the file at its Location comes back (Guzzle follows it).
     *
     * @param array<string, array{class-string, string}> $errorMappings
     */
    public function file(RequestInformation $info, array $errorMappings): \Http\Promise\Promise
    {
        return $this->adapter->sendPrimitiveAsync($info, \Psr\Http\Message\StreamInterface::class, $errorMappings)
            ->then(static fn ($stream) => $stream ?? Utils::streamFor(''));
    }

    /**
     * @param list<string> $values
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $request
     */
    public function send(Operation $op, array $values, \Closure $build, \Closure $run, string $configClass, ?string $queryClass, array $query, RequestOptions|array|null $request): mixed
    {
        return $this->execute($op, $values, $build, $run, $configClass, $queryClass, $query, RequestOptions::from($request), null);
    }

    /**
     * @param list<string> $values
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $request
     */
    public function page(Operation $op, array $values, \Closure $build, \Closure $run, string $configClass, ?string $queryClass, array $query, RequestOptions|array|null $request): Page
    {
        $options = RequestOptions::from($request);
        $load = function (?int $page) use (&$load, $op, $values, $build, $run, $configClass, $queryClass, $query, $options): Page {
            $result = $this->execute($op, $values, $build, $run, $configClass, $queryClass, $query, $options, $page);
            $meta = $result !== null && method_exists($result, 'getMeta') ? $result->getMeta() : null;
            $int = static fn (string $getter): ?int => $meta !== null && method_exists($meta, $getter) && $meta->$getter() !== null ? (int) $meta->$getter() : null;
            $bool = static fn (string $getter): ?bool => $meta !== null && method_exists($meta, $getter) ? $meta->$getter() : null;
            return new Page(
                array_values($result?->getItems() ?? []),
                $int('getPage'),
                $int('getLimit'),
                $int('getTotal'),
                $int('getPageCount'),
                $bool('getHasNextPage'),
                $bool('getHasPreviousPage'),
                $int('getNextPage'),
                $int('getPreviousPage'),
                \Closure::fromCallable($load),
            );
        };
        return $load(null);
    }

    /**
     * @param list<string> $values
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $request
     */
    public function iterate(Operation $op, array $values, \Closure $build, \Closure $run, string $configClass, ?string $queryClass, array $query, RequestOptions|array|null $request): PageIterator
    {
        return new PageIterator(fn () => $this->page($op, $values, $build, $run, $configClass, $queryClass, $query, $request));
    }

    /**
     * An array body becomes the generated model by a JSON round trip, so callers can pass plain arrays.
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
        $json = json_encode($body === [] ? new \stdClass() : $body, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_SLASHES);
        $node = $this->adapter->getParseNodeFactory()->getRootParseNode('application/json', Utils::streamFor($json));
        $model = $node->getObjectValue([$class, 'createFromDiscriminatorValue']);
        if (!$model instanceof Parsable) {
            throw new TillorConfigurationException("Cannot build {$class} from the given array.");
        }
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
     */
    private function execute(Operation $op, array $values, \Closure $build, \Closure $run, string $configClass, ?string $queryClass, array $query, RequestOptions $options, ?int $page): mixed
    {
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
        $context = new RequestContext(
            $organizationId,
            $op->idempotent || $options->idempotencyKey !== null,
            $this->credentials,
            $options->timeout,
            $options->maxRetries,
            $headers,
        );
        $config = $queryClass !== null
            ? new $configClass(null, [$context], $this->query($op, $queryClass, $query, $page))
            : new $configClass(null, [$context]);
        try {
            return $run($build($this->adapter, $path), $config)->wait();
        } catch (TillorException $e) {
            throw $e;
        } catch (ApiException $e) {
            throw TillorApiException::fromKiota($e, $organizationId);
        } catch (TransferException $e) {
            throw new TillorConnectionException("{$op->method} {$op->key}: {$e->getMessage()}", $organizationId, false, $e);
        }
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
     * Fills the generated query-parameter object from an array keyed by the API's parameter names.
     *
     * @param class-string $class
     * @param array<string, mixed> $query
     */
    private function query(Operation $op, string $class, array $query, ?int $page): object
    {
        $map = self::$queryMaps[$class] ??= self::queryMap($class);
        $qp = new $class();
        if ($page !== null) {
            $query['page'] = $page;
        }
        foreach ($query as $key => $value) {
            if ($value === null) {
                continue;
            }
            if (!isset($map[$key])) {
                throw new TillorConfigurationException("{$op->key}: unknown query parameter '{$key}'");
            }
            [$property, $type, $nullable] = $map[$key];
            if ($type === 'array') {
                $value = is_array($value) ? array_values($value) : [$value];
            } elseif ($type !== null && is_subclass_of($type, Enum::class)) {
                $value = $value instanceof Enum ? $value : new $type((string) $value);
            } elseif ($type === \DateTime::class) {
                $value = match (true) {
                    $value instanceof \DateTime => $value,
                    $value instanceof \DateTimeInterface => \DateTime::createFromInterface($value),
                    default => new \DateTime((string) $value),
                };
            } elseif ($type === 'float' && is_int($value)) {
                $value = (float) $value;
            } elseif ($type === 'int' && is_float($value) && floor($value) === $value) {
                $value = (int) $value;
            }
            try {
                $qp->$property = $value;
            } catch (\TypeError $e) {
                throw new TillorConfigurationException("{$op->key}: query parameter '{$key}' must be {$type}", 0, $e);
            }
            unset($nullable);
        }
        return $qp;
    }

    /**
     * @param class-string $class
     * @return array<string, array{0: string, 1: ?string, 2: bool}>
     */
    private static function queryMap(string $class): array
    {
        $map = [];
        foreach ((new \ReflectionClass($class))->getProperties() as $property) {
            $doc = $property->getDocComment() ?: '';
            $key = preg_match('/@QueryParameter\("([^"]+)"\)/', $doc, $m) ? $m[1] : $property->getName();
            $type = $property->getType();
            $map[$key] = [$property->getName(), $type instanceof \ReflectionNamedType ? $type->getName() : null, $type?->allowsNull() ?? true];
        }
        return $map;
    }
}
