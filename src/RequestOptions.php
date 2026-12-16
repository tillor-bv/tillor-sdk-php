<?php

declare(strict_types=1);

namespace Tillor;

/** Settings for one call. Every method also takes them as an array with the same keys. */
final class RequestOptions
{
    /**
     * @param float|null $timeout Seconds per attempt; overrides the client's timeout.
     * @param int|null $maxRetries Retries for this call; 0 turns them off.
     * @param string|null $idempotencyKey Sent as Idempotency-Key and makes a POST or PATCH retryable.
     *     The Tillor API does not deduplicate on this header yet, so a retried POST can run twice.
     * @param array<string, string> $headers Extra request headers.
     * @param string|null $organization Organization id or slug for this call only.
     * @param float|null $connectTimeout Seconds to wait for the connection per attempt; overrides the client's
     *     connectTimeout.
     */
    public function __construct(
        public readonly ?float $timeout = null,
        public readonly ?int $maxRetries = null,
        public readonly ?string $idempotencyKey = null,
        public readonly array $headers = [],
        public readonly ?string $organization = null,
        public readonly ?float $connectTimeout = null,
    ) {
    }

    /** @param self|array<string, mixed>|null $options */
    public static function from(self|array|null $options): self
    {
        if ($options instanceof self) {
            return $options;
        }
        $options ??= [];
        $known = ['timeout', 'connectTimeout', 'maxRetries', 'idempotencyKey', 'headers', 'organization'];
        $unknown = array_diff(array_keys($options), $known);
        if ($unknown) {
            throw new TillorConfigurationException('Unknown request option(s): ' . implode(', ', $unknown));
        }
        return new self(
            isset($options['timeout']) ? (float) $options['timeout'] : null,
            $options['maxRetries'] ?? null,
            $options['idempotencyKey'] ?? null,
            $options['headers'] ?? [],
            $options['organization'] ?? null,
            isset($options['connectTimeout']) ? (float) $options['connectTimeout'] : null,
        );
    }
}
