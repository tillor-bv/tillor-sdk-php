<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember27 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember27_obMode|null $obMode The obMode property
    */
    private ?CommandsPostRequestBody_commandMember27_obMode $obMode = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember27_wires|null $wires The wires property
    */
    private ?CommandsPostRequestBody_commandMember27_wires $wires = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember27
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember27 {
        return new CommandsPostRequestBody_commandMember27();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'obMode' => fn(ParseNode $n) => $o->setObMode($n->getEnumValue(CommandsPostRequestBody_commandMember27_obMode::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'wires' => fn(ParseNode $n) => $o->setWires($n->getObjectValue([CommandsPostRequestBody_commandMember27_wires::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the obMode property value. The obMode property
     * @return CommandsPostRequestBody_commandMember27_obMode|null
    */
    public function getObMode(): ?CommandsPostRequestBody_commandMember27_obMode {
        return $this->obMode;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Gets the wires property value. The wires property
     * @return CommandsPostRequestBody_commandMember27_wires|null
    */
    public function getWires(): ?CommandsPostRequestBody_commandMember27_wires {
        return $this->wires;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('obMode', $this->getObMode());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeObjectValue('wires', $this->getWires());
    }

    /**
     * Sets the obMode property value. The obMode property
     * @param CommandsPostRequestBody_commandMember27_obMode|null $value Value to set for the obMode property.
    */
    public function setObMode(?CommandsPostRequestBody_commandMember27_obMode $value): void {
        $this->obMode = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

    /**
     * Sets the wires property value. The wires property
     * @param CommandsPostRequestBody_commandMember27_wires|null $value Value to set for the wires property.
    */
    public function setWires(?CommandsPostRequestBody_commandMember27_wires $value): void {
        $this->wires = $value;
    }

}
