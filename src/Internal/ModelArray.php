<?php

declare(strict_types=1);

namespace Tillor\Internal;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Tillor\TillorException;

/**
 * @internal Turns a generated model into the API's JSON shape as plain PHP values (toArray(),
 * jsonSerialize()). The parser notes which keys each object had on the wire, in their order: a key that
 * came as null stays null, a key that never came stays out, and the keys keep the API's order.
 */
final class ModelArray
{
    /** @var \WeakMap<object, list<string>>|null */
    private static ?\WeakMap $received = null;

    /**
     * Called by the parser for every object it fills from JSON.
     *
     * @param list<string> $keys The object's keys as they came, in order.
     */
    public static function received(object $model, array $keys): void
    {
        self::$received ??= new \WeakMap();
        self::$received[$model] = $keys;
    }

    /** @return list<string>|null The keys $model had on the wire; null for a model built in code. */
    public static function receivedKeys(object $model): ?array
    {
        return self::$received !== null && isset(self::$received[$model]) ? self::$received[$model] : null;
    }

    /** @return array<string, mixed> */
    public static function toArray(Parsable $model): array
    {
        $value = self::value($model, false);
        if (!is_array($value)) {
            throw new TillorException(sprintf('%s holds a %s, not an object; use jsonSerialize() for its value.', $model::class, get_debug_type($value)));
        }
        return $value;
    }

    /** The value json_encode() writes for $model: an object without fields encodes as {}. */
    public static function toJson(Parsable $model): mixed
    {
        return self::value($model, true);
    }

    private static function value(Parsable $model, bool $json): mixed
    {
        $writer = new ArraySerializationWriter($json);
        $writer->writeObjectValue(null, $model);
        return $writer->result();
    }
}
