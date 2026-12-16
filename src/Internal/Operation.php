<?php

declare(strict_types=1);

namespace Tillor\Internal;

/** @internal What the generated facade knows about one API operation. */
final class Operation
{
    /** @param list<string> $pathPlaceholders */
    public function __construct(
        public readonly string $key,
        public readonly string $method,
        public readonly bool $orgScoped,
        public readonly bool $idempotent,
        public readonly array $pathPlaceholders,
        public readonly ?string $organizationPlaceholder,
    ) {
    }
}
