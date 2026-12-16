<?php

declare(strict_types=1);

namespace Tillor\Internal;

use GuzzleHttp\Psr7\Utils;
use Microsoft\Kiota\Abstractions\MultiPartBody as KiotaMultiPartBody;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\FileInput;

/**
 * @internal A multipart body whose file parts carry a filename, which Kiota's own MultiPartBody
 * leaves out of Content-Disposition (and servers then treat the part as a plain field).
 */
final class MultipartBody extends KiotaMultiPartBody
{
    /** @var list<array{name: string, value: string|FileInput}> */
    private array $fields = [];

    public function addField(string $name, string|FileInput $value): void
    {
        $this->fields[] = ['name' => $name, 'value' => $value];
    }

    public function serialize(SerializationWriter $writer): void
    {
        // Written raw: Kiota's multipart writer ends lines with LF only and prefixes binary parts.
        $raw = static fn (string $text) => $writer->writeBinaryContent(null, Utils::streamFor($text));
        $boundary = $this->getBoundary();
        foreach ($this->fields as $i => $field) {
            $value = $field['value'];
            $name = addcslashes($field['name'], "\"\\");
            $raw(($i > 0 ? "\r\n" : '') . "--{$boundary}\r\n");
            if ($value instanceof FileInput) {
                $filename = addcslashes($value->filename, "\"\\");
                $raw("Content-Type: {$value->contentType}\r\nContent-Disposition: form-data; name=\"{$name}\"; filename=\"{$filename}\"\r\n\r\n");
                if ($value->stream->isSeekable()) {
                    $value->stream->rewind();
                }
                $writer->writeBinaryContent(null, $value->stream);
            } else {
                $raw("Content-Disposition: form-data; name=\"{$name}\"\r\n\r\n{$value}");
            }
        }
        $raw("\r\n--{$boundary}--\r\n");
    }
}
