<?php

declare(strict_types=1);

namespace Tillor\Internal;

use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * @internal Per-call settings the facade hands to the transport. Kiota passes request options to
 * Guzzle keyed by class name, so the middleware reads it from $options[RequestContext::class].
 * The query string is built here, not by Kiota (which cannot write deepObject parameters); the
 * middleware puts it on the API request.
 */
final class RequestContext implements RequestOption
{
    /** @param array<string, string> $headers */
    public function __construct(
        public readonly ?string $organizationId,
        public readonly bool $retryable,
        public readonly Credentials $credentials,
        public readonly ?float $timeout,
        public readonly ?int $maxRetries,
        public readonly array $headers,
        public readonly string $query = '',
    ) {
    }
}
