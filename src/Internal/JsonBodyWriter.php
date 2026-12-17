<?php

declare(strict_types=1);

namespace Tillor\Internal;

use DateInterval;
use DateTime;
use GuzzleHttp\Psr7\Utils;
use Microsoft\Kiota\Abstractions\Enum;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\Date;
use Microsoft\Kiota\Abstractions\Types\Time;
use Microsoft\Kiota\Serialization\Json\JsonSerializationWriter;
use Psr\Http\Message\StreamInterface;
use Tillor\TillorConfigurationException;

/**
 * @internal Kiota's JSON writer, except that a request body the caller passed as a plain array is
 * written as that array, JSON-encoded as is (see ClientContext::body()).
 */
final class JsonBodyWriter implements SerializationWriter
{
    /** @var \WeakMap<Parsable, array<array-key, mixed>>|null */
    private static ?\WeakMap $bodies = null;

    private ?string $raw = null;

    public function __construct(private readonly SerializationWriter $inner = new JsonSerializationWriter())
    {
    }

    /**
     * Marks $model as the stand-in for $body.
     *
     * @param array<array-key, mixed> $body
     */
    public static function attach(Parsable $model, array $body): void
    {
        self::$bodies ??= new \WeakMap();
        self::$bodies[$model] = $body;
    }

    /**
     * The JSON of a plain-array body, with dates, enums and models inside it written the way the API reads them.
     *
     * @param array<array-key, mixed> $body
     */
    public static function encode(array $body): string
    {
        try {
            return json_encode($body === [] ? new \stdClass() : self::plain($body), JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } catch (\JsonException $e) {
            throw new TillorConfigurationException("The request body cannot be written as JSON: {$e->getMessage()}", 0, $e);
        }
    }

    private static function plain(mixed $value): mixed
    {
        return match (true) {
            is_array($value) => array_map(self::plain(...), $value),
            $value instanceof \DateTimeInterface => \DateTimeImmutable::createFromInterface($value)->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.v\Z'),
            $value instanceof \BackedEnum => $value->value,
            $value instanceof Enum => $value->value(),
            $value instanceof Date, $value instanceof Time => (string) $value,
            $value instanceof Parsable => self::model($value),
            default => $value,
        };
    }

    private static function model(Parsable $value): mixed
    {
        $writer = new self();
        $writer->writeObjectValue(null, $value);
        return json_decode($writer->getSerializedContent()->getContents(), false, 512, JSON_THROW_ON_ERROR);
    }

    public function writeObjectValue(?string $key, ?Parsable $value, ?Parsable ...$additionalValuesToMerge): void
    {
        if ($key === null && $value !== null && self::$bodies !== null && isset(self::$bodies[$value])) {
            $this->raw = self::encode(self::$bodies[$value]);
            return;
        }
        $this->inner->writeObjectValue($key, $value, ...$additionalValuesToMerge);
    }

    public function getSerializedContent(): StreamInterface
    {
        return $this->raw !== null ? Utils::streamFor($this->raw) : $this->inner->getSerializedContent();
    }

    public function writeStringValue(?string $key, ?string $value): void
    {
        $this->inner->writeStringValue($key, $value);
    }

    public function writeBooleanValue(?string $key, ?bool $value): void
    {
        $this->inner->writeBooleanValue($key, $value);
    }

    public function writeFloatValue(?string $key, ?float $value): void
    {
        $this->inner->writeFloatValue($key, $value);
    }

    public function writeIntegerValue(?string $key, ?int $value): void
    {
        $this->inner->writeIntegerValue($key, $value);
    }

    public function writeDateTimeValue(?string $key, ?DateTime $value): void
    {
        $this->inner->writeDateTimeValue($key, $value);
    }

    public function writeCollectionOfObjectValues(?string $key, ?array $values): void
    {
        $this->inner->writeCollectionOfObjectValues($key, $values);
    }

    public function writeEnumValue(?string $key, ?Enum $value): void
    {
        $this->inner->writeEnumValue($key, $value);
    }

    public function writeCollectionOfEnumValues(?string $key, ?array $values): void
    {
        $this->inner->writeCollectionOfEnumValues($key, $values);
    }

    public function writeNullValue(?string $key): void
    {
        $this->inner->writeNullValue($key);
    }

    public function writeAdditionalData(?array $value): void
    {
        $this->inner->writeAdditionalData($value);
    }

    public function writeDateValue(?string $key, ?Date $value): void
    {
        $this->inner->writeDateValue($key, $value);
    }

    public function writeTimeValue(?string $key, ?Time $value): void
    {
        $this->inner->writeTimeValue($key, $value);
    }

    public function writeDateIntervalValue(?string $key, ?DateInterval $value): void
    {
        $this->inner->writeDateIntervalValue($key, $value);
    }

    public function writeCollectionOfPrimitiveValues(?string $key, ?array $value): void
    {
        $this->inner->writeCollectionOfPrimitiveValues($key, $value);
    }

    public function writeAnyValue(?string $key, $value): void
    {
        $this->inner->writeAnyValue($key, $value);
    }

    public function writeBinaryContent(?string $key, ?StreamInterface $value): void
    {
        $this->inner->writeBinaryContent($key, $value);
    }

    public function setOnBeforeObjectSerialization(?callable $value): void
    {
        $this->inner->setOnBeforeObjectSerialization($value);
    }

    public function getOnBeforeObjectSerialization(): ?callable
    {
        return $this->inner->getOnBeforeObjectSerialization();
    }

    public function setOnAfterObjectSerialization(?callable $value): void
    {
        $this->inner->setOnAfterObjectSerialization($value);
    }

    public function getOnAfterObjectSerialization(): ?callable
    {
        return $this->inner->getOnAfterObjectSerialization();
    }

    public function setOnStartObjectSerialization(?callable $value): void
    {
        $this->inner->setOnStartObjectSerialization($value);
    }

    public function getOnStartObjectSerialization(): ?callable
    {
        return $this->inner->getOnStartObjectSerialization();
    }
}
