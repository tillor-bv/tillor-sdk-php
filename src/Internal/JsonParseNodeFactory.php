<?php

declare(strict_types=1);

namespace Tillor\Internal;

use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeFactory;
use Psr\Http\Message\StreamInterface;

/** @internal Builds the SDK's JSON parse node (unknown enum values parse to null). */
final class JsonParseNodeFactory implements ParseNodeFactory
{
    public function getRootParseNode(string $contentType, StreamInterface $rawResponse): ParseNode
    {
        if (strcasecmp($this->getValidContentType(), $contentType) !== 0) {
            throw new \InvalidArgumentException("expected a {$this->getValidContentType()} content type.");
        }
        // A body someone already read (a middleware, a test double) is read from the start.
        if ($rawResponse->isSeekable()) {
            $rawResponse->rewind();
        }
        $contents = $rawResponse->getContents();
        if ($contents === '') {
            throw new \InvalidArgumentException('$rawResponse cannot be empty.');
        }
        try {
            $content = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new \RuntimeException('The was a problem parsing the response.', 1, $e);
        }
        return new JsonParseNode($content);
    }

    public function getValidContentType(): string
    {
        return 'application/json';
    }
}
