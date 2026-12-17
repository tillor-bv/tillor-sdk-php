<?php

// Forked from microsoft/kiota-serialization-json-php 2.3.1 (MIT, Copyright (c) Microsoft Corporation).
// Change: an enum value this SDK version does not know parses to null instead of throwing, so a
// value added to the API later does not break every response that carries it. It also notes which keys
// each object had on the wire (ModelArray), so toArray() keeps a null that came and leaves out a key
// that did not.


namespace Tillor\Internal;

use DateInterval;
use DateTime;
use Exception;
use GuzzleHttp\Psr7\Utils;
use InvalidArgumentException;
use Microsoft\Kiota\Abstractions\Enum;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeFromStringTrait;
use Microsoft\Kiota\Abstractions\Types\Date;
use Microsoft\Kiota\Abstractions\Types\Time;
use Psr\Http\Message\StreamInterface;

/**
 * @method onBeforeAssignFieldValues(Parsable $result)
 * @method onAfterAssignFieldValues(Parsable $result)
 */
final class JsonParseNode implements ParseNode
{
    use ParseNodeFromStringTrait;

    /** @var mixed|null $jsonNode*/
    private $jsonNode;

    /** @var callable|null */
    public $onBeforeAssignFieldValues;
    /** @var callable|null */
    public $onAfterAssignFieldValues;
    /**
     * @param mixed|null $content
     */
    public function __construct($content) {
        $this->jsonNode = $content;

    }

    /**
     * @inheritDoc
     */
    public function getChildNode(string $identifier): ?ParseNode {
        if ((!is_array($this->jsonNode)) || (($this->jsonNode[$identifier] ?? null) === null)) {
            return null;
        }
        return new self($this->jsonNode[$identifier]);
    }

    /**
     * @inheritDoc
     */
    public function getStringValue(): ?string {
        return self::getStringValueFromRaw($this->jsonNode);
    }

    /**
     * @inheritDoc
     */
    public function getBooleanValue(): ?bool {
        return self::getBooleanValueFromRaw($this->jsonNode);
    }

    /**
     * @inheritDoc
     */
    public function getIntegerValue(): ?int {
        return self::getIntegerValueFromRaw($this->jsonNode);
    }

    /**
     * @inheritDoc
     */
    public function getFloatValue(): ?float {
        return self::getFloatValueFromRaw($this->jsonNode);
    }

    private static function getStringValueFromRaw(mixed $rawValue): ?string {
        return is_string($rawValue) ? $rawValue : null;
    }

    private static function getBooleanValueFromRaw(mixed $rawValue): ?bool {
        return is_bool($rawValue) ? $rawValue : null;
    }

    private static function getIntegerValueFromRaw(mixed $rawValue): ?int {
        return is_int($rawValue) ? $rawValue : null;
    }

    private static function getFloatValueFromRaw(mixed $rawValue): ?float {
        if (is_float($rawValue)) {
            return $rawValue;
        }
        if (is_int($rawValue)) {
            return floatval($rawValue);
        }
        return null;
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function getCollectionOfObjectValues(array $type): ?array {
        if (!is_array($this->jsonNode)) {
            return null;
        }
        $result = array_map(static function ($value) use ($type) {
            return (new self($value))->getObjectValue($type);
        }, $this->jsonNode);
        return array_filter($result, fn ($item) => !is_null($item));
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function getObjectValue(array $type): ?Parsable {
        if ($this->jsonNode === null) {
            return null;
        }
        if (!is_subclass_of($type[0], Parsable::class)){
            throw new InvalidArgumentException("Invalid type $type[0] provided.");
        }
        if (!is_callable($type, true, $callableString)) {
            throw new InvalidArgumentException('Undefined method '. $type[1]);
        }
        $result = $callableString($this);
        if($this->getOnBeforeAssignFieldValues() !== null) {
            $this->getOnBeforeAssignFieldValues()($result);
        }
        $this->assignFieldValues($result);
        if ($this->getOnAfterAssignFieldValues() !== null){
            $this->getOnAfterAssignFieldValues()($result);
        }
        return $result;
    }

    /**
     * @param Parsable|AdditionalDataHolder $result
     * @return void
     */
    private function assignFieldValues($result): void {
        $fieldDeserializers = [];
        if (is_a($result, Parsable::class)){
            $fieldDeserializers = $result->getFieldDeserializers();
        }
        $isAdditionalDataHolder = false;
        $additionalData = [];
        if (is_a($result, AdditionalDataHolder::class)) {
            $isAdditionalDataHolder = true;
            $additionalData = $result->getAdditionalData() ?? [];
        }
        if (is_array($this->jsonNode)) {
            if (!array_is_list($this->jsonNode) || $this->jsonNode === []) {
                ModelArray::received($result, array_map('strval', array_keys($this->jsonNode)));
            }
            foreach ($this->jsonNode as $key => $value) {
                $deserializer = $fieldDeserializers[$key] ?? null;

                if ($deserializer !== null) {
                    $deserializer(new self($value));
                } else {
                    $key                  = (string)$key;
                    $additionalData[$key] = $value;
                }
            }
        }

        if ( $isAdditionalDataHolder ) {
            $result->setAdditionalData($additionalData);
        }
    }

    /**
     * @inheritDoc
     */
    public function getEnumValue(string $targetEnum): ?Enum{
        if ($this->jsonNode === null){
            return null;
        }
        if (!is_subclass_of($targetEnum, Enum::class)) {
            throw new InvalidArgumentException('Invalid enum provided.');
        }
        return self::enum($targetEnum, $this->jsonNode);
    }

    /**
     * @inheritDoc
     */
    public function getCollectionOfEnumValues(string $targetClass): ?array {
        if (!is_array($this->jsonNode)) {
            return null;
        }
        if (!is_subclass_of($targetClass, Enum::class)) {
            throw new InvalidArgumentException('Invalid enum provided.');
        }
        $result = array_map(static function ($x) use ($targetClass) {
            if ($x === null) {
                return null;
            }
            return self::enum($targetClass, $x);
        }, $this->jsonNode);
        return array_filter($result, fn ($item) => !is_null($item));
    }

    /**
     * @inheritDoc
     */
    public function getOnBeforeAssignFieldValues(): ?callable {
        return $this->onBeforeAssignFieldValues;
    }

    /**
     * @inheritDoc
     */
    public function getOnAfterAssignFieldValues(): ?callable {
        return $this->onAfterAssignFieldValues;
    }

    /**
     * @inheritDoc
     */
    public function setOnAfterAssignFieldValues(callable $value): void {
        $this->onAfterAssignFieldValues = $value;
    }

    /**
     * @inheritDoc
     */
    public function setOnBeforeAssignFieldValues(callable $value): void {
        $this->onBeforeAssignFieldValues = $value;
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function getCollectionOfPrimitiveValues(?string $typeName = null): ?array {
        if (!is_array($this->jsonNode)) {
            return null;
        }
        return array_map(static function ($x) use ($typeName) {
            $type = empty($typeName) ? get_debug_type($x) : $typeName;
            switch ($type) {
                case 'bool':
                    return JsonParseNode::getBooleanValueFromRaw($x);
                case 'string':
                    return JsonParseNode::getStringValueFromRaw($x);
                case 'int':
                    return JsonParseNode::getIntegerValueFromRaw($x);
                case 'float':
                    return JsonParseNode::getFloatValueFromRaw($x);
                case 'null':
                    return null;
                case 'array':
                    return (new self($x))->getCollectionOfPrimitiveValues();
                case Date::class:
                    return JsonParseNode::getDateValueFromRaw($x);
                case Time::class:
                    return JsonParseNode::getTimeValueFromRaw($x);
                default:
                    if (is_subclass_of($type, Enum::class)) {
                        return $x !== null ? new $type($x) : null;
                    }
                    if (is_subclass_of($type, StreamInterface::class)) {
                        return (new self($x))->getBinaryContent();
                    }
                    throw new InvalidArgumentException("Unable to decode type $type");
            }
        }, $this->jsonNode);
    }

    /**
     * @return mixed
     * @throws Exception
     */
    public function getAnyValue(string $type) {
        switch ($type){
            case 'bool':
                return $this->getBooleanValue();
            case 'string':
                return $this->getStringValue();
            case 'int':
                return $this->getIntegerValue();
            case 'float':
                return $this->getFloatValue();
            case 'null':
                return null;
            case 'array':
                return $this->getCollectionOfPrimitiveValues();
            case Date::class:
                return $this->getDateValue();
            case Time::class:
                return $this->getTimeValue();
            default:
                if (is_subclass_of($type, Enum::class)){
                    return $this->getEnumValue($type);
                }
                if (is_subclass_of($type, StreamInterface::class)) {
                    return $this->getBinaryContent();
                }
                throw new InvalidArgumentException("Unable to decode type $type");
        }

    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function getDateValue(): ?Date {
        return self::getDateValueFromRaw($this->jsonNode);
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function getTimeValue(): ?Time {
        return self::getTimeValueFromRaw($this->jsonNode);
    }

    private static function getDateValueFromRaw(mixed $rawValue): ?Date {
        return ($rawValue !== null) ? new Date(strval($rawValue)) : null;
    }

    private static function getTimeValueFromRaw(mixed $rawValue): ?Time {
        return ($rawValue !== null) ? new Time(strval($rawValue)) : null;
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function getDateTimeValue(): ?DateTime {
        return ($this->jsonNode !== null) ? new DateTime(strval($this->jsonNode)) : null;
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function getDateIntervalValue(): ?DateInterval{
        if ($this->jsonNode === null){
            return null;
        }
        return $this->parseDateIntervalFromString(strval($this->jsonNode));
    }

    public function getBinaryContent(): ?StreamInterface {
        if (is_null($this->jsonNode)) {
            return null;
        } elseif (is_array($this->jsonNode)) {
            return Utils::streamFor(json_encode($this->jsonNode, JSON_THROW_ON_ERROR));
        }
        return Utils::streamFor(strval($this->jsonNode));
    }

    private static function enum(string $class, mixed $value): ?Enum
    {
        try {
            return new $class($value);
        } catch (InvalidArgumentException) {
            return null;
        }
    }
}
