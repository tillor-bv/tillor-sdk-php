<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember21 implements Parsable 
{
    /**
     * @var CommandsPostRequestBody_commandMember21_minutes|null $minutes The minutes property
    */
    private ?CommandsPostRequestBody_commandMember21_minutes $minutes = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember21
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember21 {
        return new CommandsPostRequestBody_commandMember21();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'minutes' => fn(ParseNode $n) => $o->setMinutes($n->getObjectValue([CommandsPostRequestBody_commandMember21_minutes::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the minutes property value. The minutes property
     * @return CommandsPostRequestBody_commandMember21_minutes|null
    */
    public function getMinutes(): ?CommandsPostRequestBody_commandMember21_minutes {
        return $this->minutes;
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
        $writer->writeObjectValue('minutes', $this->getMinutes());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the minutes property value. The minutes property
     * @param CommandsPostRequestBody_commandMember21_minutes|null $value Value to set for the minutes property.
    */
    public function setMinutes(?CommandsPostRequestBody_commandMember21_minutes $value): void {
        $this->minutes = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
