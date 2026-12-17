<?php

declare(strict_types=1);

namespace Tillor\Internal;

/**
 * @internal Mixed into every generated model by codegen (codegen/emit/php.mjs): toArray() and
 * json_encode() give the API's JSON shape. See the README, "Models as arrays".
 */
trait ModelToArray
{
    /**
     * The model in the API's JSON shape: wire names as keys, nested models and lists as arrays, enums as
     * their value, dates as ISO strings (`2026-07-01T08:00:00.000Z`, `2026-07-01`). A field that came as
     * null is null; a field that did not come (or that you never set) is left out.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ModelArray::toArray($this);
    }

    public function jsonSerialize(): mixed
    {
        return ModelArray::toJson($this);
    }
}
