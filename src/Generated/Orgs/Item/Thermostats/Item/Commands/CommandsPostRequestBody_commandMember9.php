<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember9 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember9_mode|null $mode The mode property
    */
    private ?CommandsPostRequestBody_commandMember9_mode $mode = null;
    
    /**
     * @var float|null $targetTemperature The targetTemperature property
    */
    private ?float $targetTemperature = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember9
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember9 {
        return new CommandsPostRequestBody_commandMember9();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(CommandsPostRequestBody_commandMember9_mode::class)),
            'targetTemperature' => fn(ParseNode $n) => $o->setTargetTemperature($n->getFloatValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the mode property value. The mode property
     * @return CommandsPostRequestBody_commandMember9_mode|null
    */
    public function getMode(): ?CommandsPostRequestBody_commandMember9_mode {
        return $this->mode;
    }

    /**
     * Gets the targetTemperature property value. The targetTemperature property
     * @return float|null
    */
    public function getTargetTemperature(): ?float {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeFloatValue('targetTemperature', $this->getTargetTemperature());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the mode property value. The mode property
     * @param CommandsPostRequestBody_commandMember9_mode|null $value Value to set for the mode property.
    */
    public function setMode(?CommandsPostRequestBody_commandMember9_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the targetTemperature property value. The targetTemperature property
     * @param float|null $value Value to set for the targetTemperature property.
    */
    public function setTargetTemperature(?float $value): void {
        $this->targetTemperature = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
