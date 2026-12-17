<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember8 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember8_mode|null $mode The mode property
    */
    private ?CommandsPostRequestBody_commandMember8_mode $mode = null;
    
    /**
     * @var int|null $targetTemperature The targetTemperature property
    */
    private ?int $targetTemperature = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember8_unit|null $unit The unit property
    */
    private ?CommandsPostRequestBody_commandMember8_unit $unit = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember8
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember8 {
        return new CommandsPostRequestBody_commandMember8();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(CommandsPostRequestBody_commandMember8_mode::class)),
            'targetTemperature' => fn(ParseNode $n) => $o->setTargetTemperature($n->getIntegerValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'unit' => fn(ParseNode $n) => $o->setUnit($n->getEnumValue(CommandsPostRequestBody_commandMember8_unit::class)),
        ];
    }

    /**
     * Gets the mode property value. The mode property
     * @return CommandsPostRequestBody_commandMember8_mode|null
    */
    public function getMode(): ?CommandsPostRequestBody_commandMember8_mode {
        return $this->mode;
    }

    /**
     * Gets the targetTemperature property value. The targetTemperature property
     * @return int|null
    */
    public function getTargetTemperature(): ?int {
        return $this->targetTemperature;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Gets the unit property value. The unit property
     * @return CommandsPostRequestBody_commandMember8_unit|null
    */
    public function getUnit(): ?CommandsPostRequestBody_commandMember8_unit {
        return $this->unit;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeIntegerValue('targetTemperature', $this->getTargetTemperature());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeEnumValue('unit', $this->getUnit());
    }

    /**
     * Sets the mode property value. The mode property
     * @param CommandsPostRequestBody_commandMember8_mode|null $value Value to set for the mode property.
    */
    public function setMode(?CommandsPostRequestBody_commandMember8_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the targetTemperature property value. The targetTemperature property
     * @param int|null $value Value to set for the targetTemperature property.
    */
    public function setTargetTemperature(?int $value): void {
        $this->targetTemperature = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

    /**
     * Sets the unit property value. The unit property
     * @param CommandsPostRequestBody_commandMember8_unit|null $value Value to set for the unit property.
    */
    public function setUnit(?CommandsPostRequestBody_commandMember8_unit $value): void {
        $this->unit = $value;
    }

}
