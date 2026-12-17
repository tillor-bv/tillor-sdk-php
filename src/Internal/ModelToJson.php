<?php

declare(strict_types=1);

namespace Tillor\Internal;

/**
 * @internal Mixed by codegen into a union type that can hold a scalar (a string or a number), which has
 * no toArray(): json_encode() writes the value it holds.
 */
trait ModelToJson
{
    public function jsonSerialize(): mixed
    {
        return ModelArray::toJson($this);
    }
}
