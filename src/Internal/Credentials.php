<?php

declare(strict_types=1);

namespace Tillor\Internal;

use Tillor\TillorConfigurationException;

/** @internal An API key, a fixed access token or a provider callback. */
final class Credentials
{
    /**
     * @param (\Closure(?string, bool): (\Tillor\AccessToken|string))|null $provider
     */
    public function __construct(
        public readonly ?string $apiKey = null,
        public readonly ?string $accessToken = null,
        public readonly ?\Closure $provider = null,
    ) {
    }

    /** @param array<string, mixed> $options */
    public static function from(array $options, ?self $fallback = null): self
    {
        $apiKey = $options['apiKey'] ?? null;
        $accessToken = $options['accessToken'] ?? null;
        $provider = $options['credentials'] ?? null;
        $set = array_filter([$apiKey, $accessToken, $provider], fn ($v) => $v !== null);
        if (count($set) > 1) {
            throw new TillorConfigurationException('Pass one of apiKey, accessToken or credentials, not several.');
        }
        if (!$set) {
            return $fallback ?? new self();
        }
        if ($provider !== null && !is_callable($provider)) {
            throw new TillorConfigurationException('credentials must be a callable: fn (?string $organizationId, bool $forceRefresh): AccessToken|string');
        }
        return new self($apiKey, $accessToken, $provider !== null ? \Closure::fromCallable($provider) : null);
    }

    public function isEmpty(): bool
    {
        return $this->apiKey === null && $this->accessToken === null && $this->provider === null;
    }
}
