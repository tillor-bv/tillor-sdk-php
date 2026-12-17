<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember26 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember26_buttons|null $buttons The buttons property
    */
    private ?CommandsPostRequestBody_commandMember26_buttons $buttons = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember26
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember26 {
        return new CommandsPostRequestBody_commandMember26();
    }

    /**
     * Gets the buttons property value. The buttons property
     * @return CommandsPostRequestBody_commandMember26_buttons|null
    */
    public function getButtons(): ?CommandsPostRequestBody_commandMember26_buttons {
        return $this->buttons;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'buttons' => fn(ParseNode $n) => $o->setButtons($n->getObjectValue([CommandsPostRequestBody_commandMember26_buttons::class, 'createFromDiscriminatorValue'])),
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
        $writer->writeObjectValue('buttons', $this->getButtons());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the buttons property value. The buttons property
     * @param CommandsPostRequestBody_commandMember26_buttons|null $value Value to set for the buttons property.
    */
    public function setButtons(?CommandsPostRequestBody_commandMember26_buttons $value): void {
        $this->buttons = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
