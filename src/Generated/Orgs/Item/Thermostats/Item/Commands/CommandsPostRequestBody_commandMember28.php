<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember28 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember28_obMode|null $obMode The obMode property
    */
    private ?CommandsPostRequestBody_commandMember28_obMode $obMode = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember28
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember28 {
        return new CommandsPostRequestBody_commandMember28();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'obMode' => fn(ParseNode $n) => $o->setObMode($n->getEnumValue(CommandsPostRequestBody_commandMember28_obMode::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the obMode property value. The obMode property
     * @return CommandsPostRequestBody_commandMember28_obMode|null
    */
    public function getObMode(): ?CommandsPostRequestBody_commandMember28_obMode {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('obMode', $this->getObMode());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the obMode property value. The obMode property
     * @param CommandsPostRequestBody_commandMember28_obMode|null $value Value to set for the obMode property.
    */
    public function setObMode(?CommandsPostRequestBody_commandMember28_obMode $value): void {
        $this->obMode = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
