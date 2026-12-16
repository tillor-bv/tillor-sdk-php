<?php

declare(strict_types=1);

namespace Tillor;

/** A bearer token and, when known, the moment it expires. */
final class AccessToken
{
    public function __construct(
        public readonly string $accessToken,
        public readonly ?\DateTimeInterface $expiresAt = null,
    ) {
    }
}
