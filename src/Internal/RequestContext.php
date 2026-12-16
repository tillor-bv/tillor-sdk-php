<?php

declare(strict_types=1);

namespace Tillor\Internal;

use Microsoft\Kiota\Abstractions\RequestOption;
use Psr\Http\Message\ResponseInterface;

/**
 * @internal Per-call settings the facade hands to the transport. Kiota passes request options to
 * Guzzle keyed by class name, so the middleware reads it from $options[RequestContext::class].
 * The query string is built here, not by Kiota (which cannot write deepObject parameters); the
 * middleware puts it on the API request.
 */
final class RequestContext implements RequestOption
{
    /** The API's final answer, set by the middleware; the adapter reads it when Kiota parsed nothing. */
    public ?ResponseInterface $response = null;

    /** @param array<string, string> $headers */
    public function __construct(
        public readonly ?string $organizationId,
        public readonly bool $retryable,
        public readonly Credentials $credentials,
        public readonly ?float $timeout,
        public readonly ?int $maxRetries,
        public readonly array $headers,
        public readonly string $query = '',
        public readonly bool $followRedirects = true,
        public readonly ?float $connectTimeout = null,
    ) {
    }

    /** The same settings, for a request whose redirect is returned instead of followed. */
    public function withoutRedirects(): self
    {
        return new self($this->organizationId, $this->retryable, $this->credentials, $this->timeout, $this->maxRetries, $this->headers, $this->query, false, $this->connectTimeout);
    }
}
