<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember35 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember35_fanMode|null $fanMode The fanMode property
    */
    private ?CommandsPostRequestBody_commandMember35_fanMode $fanMode = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember35
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember35 {
        return new CommandsPostRequestBody_commandMember35();
    }

    /**
     * Gets the fanMode property value. The fanMode property
     * @return CommandsPostRequestBody_commandMember35_fanMode|null
    */
    public function getFanMode(): ?CommandsPostRequestBody_commandMember35_fanMode {
        return $this->fanMode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'fanMode' => fn(ParseNode $n) => $o->setFanMode($n->getEnumValue(CommandsPostRequestBody_commandMember35_fanMode::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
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
        $writer->writeEnumValue('fanMode', $this->getFanMode());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the fanMode property value. The fanMode property
     * @param CommandsPostRequestBody_commandMember35_fanMode|null $value Value to set for the fanMode property.
    */
    public function setFanMode(?CommandsPostRequestBody_commandMember35_fanMode $value): void {
        $this->fanMode = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
