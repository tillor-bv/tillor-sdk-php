<?php

declare(strict_types=1);

namespace Tillor;

use GuzzleHttp\Psr7\Utils;
use Psr\Http\Message\StreamInterface;

/** A file for a multipart upload. */
final class FileInput
{
    public readonly StreamInterface $stream;

    /**
     * @param string|resource|StreamInterface $contents The bytes, an open stream or a PSR-7 stream.
     */
    public function __construct(
        mixed $contents,
        public readonly string $filename,
        public readonly string $contentType = 'application/octet-stream',
    ) {
        $this->stream = Utils::streamFor($contents);
    }

    public static function fromPath(string $path, ?string $contentType = null): self
    {
        $handle = @fopen($path, 'rb');
        if ($handle === false) {
            throw new TillorConfigurationException("Cannot open {$path}");
        }
        $type = $contentType ?? (function_exists('mime_content_type') ? (mime_content_type($path) ?: null) : null);
        return new self($handle, basename($path), $type ?? 'application/octet-stream');
    }
}
