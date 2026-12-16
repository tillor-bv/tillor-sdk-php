<?php

declare(strict_types=1);

namespace Tillor\Internal;

use Tillor\AccessToken;
use Tillor\TillorConfigurationException;

/** @internal Caches provider tokens per provider and organization until 30 s before they expire. */
final class TokenCache
{
    /** @var \WeakMap<\Closure, array<string, array{token: string, expiresAt: ?int}>> */
    private \WeakMap $entries;

    public function __construct()
    {
        $this->entries = new \WeakMap();
    }

    public function get(\Closure $provider, ?string $organizationId, bool $forceRefresh): string
    {
        $key = $organizationId ?? '';
        $perOrg = $this->entries[$provider] ?? [];
        $cached = $perOrg[$key] ?? null;
        if ($cached !== null && !$forceRefresh && ($cached['expiresAt'] === null || $cached['expiresAt'] - 30 > time())) {
            return $cached['token'];
        }
        $result = $provider($organizationId, $forceRefresh || $cached !== null);
        if ($result instanceof AccessToken) {
            $entry = ['token' => $result->accessToken, 'expiresAt' => $result->expiresAt?->getTimestamp()];
        } elseif (is_string($result) && $result !== '') {
            $entry = ['token' => $result, 'expiresAt' => null];
        } else {
            throw new TillorConfigurationException('The credentials callback must return an AccessToken or a non-empty string.');
        }
        $perOrg[$key] = $entry;
        $this->entries[$provider] = $perOrg;
        return $entry['token'];
    }
}
