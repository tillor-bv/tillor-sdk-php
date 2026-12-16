<?php

declare(strict_types=1);

namespace Tillor\Internal;

/** @internal */
final class RetryAfter
{
    /** Seconds from a Retry-After header: a number of seconds or an HTTP date. */
    public static function parse(?string $value): ?float
    {
        if ($value === null || trim($value) === '') {
            return null;
        }
        $value = trim($value);
        if (is_numeric($value)) {
            return max(0.0, (float) $value);
        }
        $at = strtotime($value);
        return $at === false ? null : max(0.0, (float) ($at - time()));
    }
}
