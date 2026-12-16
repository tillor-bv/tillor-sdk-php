<?php

declare(strict_types=1);

namespace Tillor;

use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Kiota\Abstractions\Serialization\UntypedNode;
use Tillor\Generated\Models\TillorError;

/**
 * The API answered with an error status. `domainCode` names the specific error and is stable
 * across messages; `traceId` is what Tillor support asks for.
 */
class TillorApiException extends TillorException
{
    /**
     * @param array<string, list<string>> $headers
     */
    public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly ?string $errorCode = null,
        public readonly ?string $domainCode = null,
        public readonly mixed $issues = null,
        public readonly ?string $field = null,
        public readonly ?string $traceId = null,
        public readonly ?string $spanId = null,
        public readonly ?string $organizationId = null,
        public readonly ?float $retryAfterSeconds = null,
        public readonly array $headers = [],
        public readonly mixed $data = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    /** The error message without the status and codes. */
    public function title(): string
    {
        return $this->getMessage();
    }

    /** @internal */
    public static function fromKiota(ApiException $error, ?string $organizationId): self
    {
        $status = $error->getResponseStatusCode() ?? 0;
        $headers = $error->getResponseHeaders();
        $retryAfter = self::parseRetryAfter($headers);
        if ($error instanceof TillorError) {
            $data = $error->getData();
            $extra = self::plain($data?->getAdditionalData() ?? []);
            $issues = $extra['issues'] ?? null;
            $field = null;
            if (is_array($issues) && isset($issues[0]['path'])) {
                $path = $issues[0]['path'];
                $field = is_array($path) ? implode('.', $path) : (string) $path;
            }
            if ($retryAfter === null && isset($extra['retryAfterSeconds']) && is_numeric($extra['retryAfterSeconds'])) {
                $retryAfter = (float) $extra['retryAfterSeconds'];
            }
            $message = $error->escapedGetMessage() ?? "HTTP {$status}";
            return new self(
                $message,
                $error->getStatus() ?? $status,
                $error->escapedGetCode(),
                $data?->getDomainCode(),
                $issues,
                $field,
                $data?->getTraceId(),
                $data?->getSpanId(),
                $organizationId,
                $retryAfter,
                $headers,
                $extra,
                $error,
            );
        }
        $message = $error->getMessage() !== '' ? $error->getMessage() : "HTTP {$status}";
        return new self($message, $status, null, null, null, null, null, null, $organizationId, $retryAfter, $headers, null, $error);
    }

    /** @param array<string, list<string>|string> $headers */
    private static function parseRetryAfter(array $headers): ?float
    {
        foreach ($headers as $name => $value) {
            if (strtolower((string) $name) !== 'retry-after') {
                continue;
            }
            return Internal\RetryAfter::parse(is_array($value) ? ($value[0] ?? null) : $value);
        }
        return null;
    }

    /** @internal Turns Kiota's untyped nodes into plain arrays and scalars. */
    public static function plain(mixed $value): mixed
    {
        if ($value instanceof UntypedNode) {
            $value = $value->getValue();
        }
        if (is_array($value)) {
            return array_map([self::class, 'plain'], $value);
        }
        return $value;
    }
}
