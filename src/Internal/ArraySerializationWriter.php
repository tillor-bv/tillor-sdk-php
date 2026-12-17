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
use Psr\Http\Message\StreamInterface;

/**
 * @internal A Kiota serialization writer that builds plain PHP values instead of JSON text: wire names
 * as keys, nested models and lists as arrays, enums as their value, dates as the API writes them
 * (`2026-07-01T08:00:00.000Z`, `2026-07-01`), numbers as json_decode() reads them (a whole number is an
 * int). See ModelArray for which nulls stay.
 */
final class ArraySerializationWriter implements SerializationWriter
{
    /** @var array<string, mixed> */
    private array $values = [];

    /** @var array<string, true> Keys the model wrote as null. */
    private array $nulls = [];

    private bool $hasScalar = false;

    private mixed $scalar = null;

    /** @var list<string>|null */
    private ?array $received = null;

    private ?\Closure $onBefore = null;

    private ?\Closure $onAfter = null;

    private ?\Closure $onStart = null;

    /** @param bool $json Objects without fields become stdClass, so json_encode() writes {}. */
    public function __construct(private readonly bool $json = false)
    {
    }

    /** The object (or, for a union type holding a scalar, the scalar) written so far. */
    public function result(): mixed
    {
        if ($this->hasScalar && $this->values === []) {
            return $this->scalar;
        }
        $out = [];
        foreach ($this->received ?? [] as $key) {
            if (array_key_exists($key, $this->values)) {
                $out[$key] = $this->values[$key];
            } elseif (isset($this->nulls[$key])) {
                $out[$key] = null;
            }
        }
        $out += $this->values;
        return $out === [] && $this->json ? new \stdClass() : $out;
    }

    public function writeObjectValue(?string $key, ?Parsable $value, ?Parsable ...$additionalValuesToMerge): void
    {
        if ($key !== null) {
            if ($value === null && array_filter($additionalValuesToMerge) === []) {
                $this->null($key);
                return;
            }
            $child = new self($this->json);
            $child->writeObjectValue(null, $value, ...$additionalValuesToMerge);
            $this->values[$key] = $child->result();
            return;
        }
        // No key: the model's fields go into this object (the root, or the members of an intersection type).
        foreach ([$value, ...$additionalValuesToMerge] as $model) {
            if ($model === null) {
                continue;
            }
            $this->received ??= ModelArray::receivedKeys($model);
            if ($this->onBefore !== null) {
                ($this->onBefore)($model);
            }
            if ($this->onStart !== null) {
                ($this->onStart)($model, $this);
            }
            $model->serialize($this);
            if ($this->onAfter !== null) {
                ($this->onAfter)($model);
            }
        }
    }

    public function writeStringValue(?string $key, ?string $value): void
    {
        $this->write($key, $value);
    }

    public function writeBooleanValue(?string $key, ?bool $value): void
    {
        $this->write($key, $value);
    }

    public function writeFloatValue(?string $key, ?float $value): void
    {
        // The API's numbers are JSON numbers: a whole one reads back as json_decode() reads it, as an int.
        $this->write($key, $value !== null && floor($value) === $value && abs($value) < 2 ** 53 ? (int) $value : $value);
    }

    public function writeIntegerValue(?string $key, ?int $value): void
    {
        $this->write($key, $value);
    }

    public function writeDateTimeValue(?string $key, ?DateTime $value): void
    {
        $this->write($key, $value === null ? null : $this->plain($value));
    }

    public function writeDateValue(?string $key, ?Date $value): void
    {
        $this->write($key, $value === null ? null : (string) $value);
    }

    public function writeTimeValue(?string $key, ?Time $value): void
    {
        $this->write($key, $value === null ? null : (string) $value);
    }

    public function writeDateIntervalValue(?string $key, ?DateInterval $value): void
    {
        $this->write($key, $value === null ? null : $this->plain($value));
    }

    public function writeEnumValue(?string $key, ?Enum $value): void
    {
        $this->write($key, $value?->value());
    }

    public function writeCollectionOfObjectValues(?string $key, ?array $values): void
    {
        $this->write($key, $values === null ? null : array_values(array_map($this->plain(...), $values)));
    }

    public function writeCollectionOfEnumValues(?string $key, ?array $values): void
    {
        $this->write($key, $values === null ? null : array_values(array_map($this->plain(...), $values)));
    }

    public function writeCollectionOfPrimitiveValues(?string $key, ?array $value): void
    {
        $this->write($key, $value === null ? null : $this->plain($value));
    }

    public function writeAnyValue(?string $key, $value): void
    {
        $this->write($key, $this->plain($value));
    }

    public function writeBinaryContent(?string $key, ?StreamInterface $value): void
    {
        $this->write($key, $value === null ? null : $this->plain($value));
    }

    public function writeNullValue(?string $key): void
    {
        if ($key !== null) {
            $this->values[$key] = null;
        }
    }

    public function writeAdditionalData(?array $value): void
    {
        // Values the model has no property for: what came on the wire, or what a free-form JSON setter stored.
        foreach ($value ?? [] as $key => $item) {
            $this->values[(string) $key] = $this->plain($item);
        }
    }

    public function getSerializedContent(): StreamInterface
    {
        return Utils::streamFor(json_encode($this->result(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    public function setOnBeforeObjectSerialization(?callable $value): void
    {
        $this->onBefore = $value === null ? null : \Closure::fromCallable($value);
    }

    public function getOnBeforeObjectSerialization(): ?callable
    {
        return $this->onBefore;
    }

    public function setOnAfterObjectSerialization(?callable $value): void
    {
        $this->onAfter = $value === null ? null : \Closure::fromCallable($value);
    }

    public function getOnAfterObjectSerialization(): ?callable
    {
        return $this->onAfter;
    }

    public function setOnStartObjectSerialization(?callable $value): void
    {
        $this->onStart = $value === null ? null : \Closure::fromCallable($value);
    }

    public function getOnStartObjectSerialization(): ?callable
    {
        return $this->onStart;
    }

    private function write(?string $key, mixed $value): void
    {
        if ($key === null) {
            // A union type that holds a scalar writes it without a key.
            if ($value !== null) {
                $this->hasScalar = true;
                $this->scalar = $value;
            }
            return;
        }
        if ($value === null) {
            $this->null($key);
            return;
        }
        $this->values[$key] = $value;
    }

    /** A null is kept only when the key came on the wire; an intersection member's value wins over another's null. */
    private function null(string $key): void
    {
        if (!array_key_exists($key, $this->values)) {
            $this->nulls[$key] = true;
        }
    }

    private function plain(mixed $value): mixed
    {
        return match (true) {
            is_array($value) => array_map($this->plain(...), $value),
            $value instanceof Parsable => self::model($value, $this->json),
            $value instanceof \DateTimeInterface => \DateTimeImmutable::createFromInterface($value)->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.v\Z'),
            $value instanceof Enum => $value->value(),
            $value instanceof \BackedEnum => $value->value,
            $value instanceof Date, $value instanceof Time => (string) $value,
            $value instanceof DateInterval => self::duration($value),
            $value instanceof StreamInterface => (string) $value,
            default => $value,
        };
    }

    private static function model(Parsable $model, bool $json): mixed
    {
        $writer = new self($json);
        $writer->writeObjectValue(null, $model);
        return $writer->result();
    }

    private static function duration(DateInterval $value): string
    {
        $date = ($value->y ? "{$value->y}Y" : '') . ($value->m ? "{$value->m}M" : '') . ($value->d ? "{$value->d}D" : '');
        $time = ($value->h ? "{$value->h}H" : '') . ($value->i ? "{$value->i}M" : '') . ($value->s ? "{$value->s}S" : '');
        $text = 'P' . $date . ($time !== '' ? "T{$time}" : '');
        return ($value->invert ? '-' : '') . ($text === 'P' ? 'PT0S' : $text);
    }
}
