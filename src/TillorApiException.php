<?php

declare(strict_types=1);

namespace Tillor;

use Microsoft\Kiota\Abstractions\ApiException;
use Psr\Http\Message\ResponseInterface;
use Tillor\Generated\Models\TillorError;

/**
 * The API answered with an error status. `domainCode` names the specific error and is stable
 * across messages; `traceId` is what Tillor support asks for. getRawBody() is the body as it came,
 * for logging an answer the SDK could not read (an HTML page from a proxy).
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
        public readonly ?string $rawBody = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    /** The error message without the status and codes. */
    public function title(): string
    {
        return $this->getMessage();
    }

    /** The HTTP status the API answered with (0 when no answer came with the error). */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /** @return array<string, list<string>|string> The response headers. */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /** The response body as it came, undecoded; null when there was none to keep. */
    public function getRawBody(): ?string
    {
        return $this->rawBody;
    }

    /** @internal */
    public static function fromKiota(ApiException $error, ?string $organizationId, ?ResponseInterface $response = null): self
    {
        $status = $error->getResponseStatusCode() ?? $response?->getStatusCode() ?? 0;
        $headers = $error->getResponseHeaders() ?: ($response?->getHeaders() ?? []);
        $retryAfter = self::parseRetryAfter($headers);
        $rawBody = self::bodyOf($response);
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
            $message = $error->escapedGetMessage() ?? self::describe("Tillor API returned HTTP {$status}", $response);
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
                $rawBody,
            );
        }
        if ($status >= 400 && $response !== null) {
            // A status without an error class (418, 502) or a body Kiota could not read as one.
            return self::fromResponse($response, $organizationId, $error);
        }
        $message = $status >= 400 || $error->getMessage() === '' ? "Tillor API returned HTTP {$status}" : $error->getMessage();
        return new self($message, $status, null, null, null, null, null, null, $organizationId, $retryAfter, $headers, null, $error, $rawBody);
    }

    /**
     * @internal An error answer read straight from the response: `Tillor API returned HTTP 502: <the API's
     *     message, or the start of the body>`, with the codes of a Tillor error body when it has them.
     */
    public static function fromResponse(ResponseInterface $response, ?string $organizationId, ?\Throwable $previous = null): self
    {
        $status = $response->getStatusCode();
        $headers = $response->getHeaders();
        $rawBody = self::bodyOf($response);
        $json = self::decode($rawBody);
        $data = is_array($json['data'] ?? null) ? $json['data'] : [];
        $issues = $data['issues'] ?? null;
        $field = null;
        if (is_array($issues) && isset($issues[0]['path'])) {
            $path = $issues[0]['path'];
            $field = is_array($path) ? implode('.', $path) : (string) $path;
        }
        $retryAfter = self::parseRetryAfter($headers);
        if ($retryAfter === null && isset($data['retryAfterSeconds']) && is_numeric($data['retryAfterSeconds'])) {
            $retryAfter = (float) $data['retryAfterSeconds'];
        }
        $string = static fn (mixed $value): ?string => is_string($value) && $value !== '' ? $value : null;
        return new self(
            self::describe("Tillor API returned HTTP {$status}", $response),
            $status,
            $string($json['code'] ?? null),
            $string($data['domainCode'] ?? null),
            $issues,
            $field,
            $string($data['traceId'] ?? null),
            $string($data['spanId'] ?? null),
            $organizationId,
            $retryAfter,
            $headers,
            $json === null ? null : $data,
            $previous,
            $rawBody,
        );
    }

    /**
     * @internal $prefix, then `: ` and the API's message when the body has one, else the start of the body
     *     (tags and runs of whitespace removed, cut at 200 characters).
     */
    public static function describe(string $prefix, ?ResponseInterface $response): string
    {
        $body = self::bodyOf($response);
        if ($body === null || trim($body) === '') {
            return $prefix;
        }
        $json = self::decode($body);
        $message = $json['message'] ?? $json['error']['message'] ?? $json['error'] ?? null;
        if (is_string($message) && trim($message) !== '') {
            return "{$prefix}: " . trim($message);
        }
        $text = $body;
        if ($json === null && (str_contains(strtolower($response?->getHeaderLine('Content-Type') ?? ''), 'html') || preg_match('/^\s*</', $body))) {
            $text = (string) preg_replace('#<(script|style|head)\b[^>]*>.*?</\1>#is', ' ', $text);
            $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));
        if ($text === '') {
            return $prefix;
        }
        return "{$prefix}: " . (mb_strlen($text) > 200 ? rtrim(mb_substr($text, 0, 200)) . '…' : $text);
    }

    /** @internal The body of $response as it came; null without one or when it can no longer be read. */
    public static function bodyOf(?ResponseInterface $response): ?string
    {
        if ($response === null) {
            return null;
        }
        $body = $response->getBody();
        if (!$body->isSeekable()) {
            return null;
        }
        $body->rewind();
        $contents = $body->getContents();
        $body->rewind();
        return $contents;
    }

    /** @return array<array-key, mixed>|null */
    private static function decode(?string $body): ?array
    {
        if ($body === null || $body === '') {
            return null;
        }
        try {
            $json = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }
        return is_array($json) ? $json : null;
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
        if (is_array($value)) {
            return array_map([self::class, 'plain'], $value);
        }
        return $value;
    }
}
