<?php

declare(strict_types=1);

namespace Tillor\Internal;

use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriterFactory;

/** @internal Hands Kiota the SDK's JSON writer (plain-array bodies go out as written). */
final class JsonBodyWriterFactory implements SerializationWriterFactory
{
    public function getSerializationWriter(string $contentType): SerializationWriter
    {
        if (strcasecmp($this->getValidContentType(), $contentType) !== 0) {
            throw new \InvalidArgumentException("expected a {$this->getValidContentType()} content type.");
        }
        return new JsonBodyWriter();
    }

    public function getValidContentType(): string
    {
        return 'application/json';
    }
}
