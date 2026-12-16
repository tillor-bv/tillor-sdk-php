<?php

declare(strict_types=1);

namespace Tillor;

/** The request never got an HTTP response: DNS, TLS, a reset connection or a timeout. */
class TillorConnectionException extends TillorException
{
    public function __construct(
        string $message,
        public readonly ?string $organizationId = null,
        public readonly bool $timedOut = false,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}
