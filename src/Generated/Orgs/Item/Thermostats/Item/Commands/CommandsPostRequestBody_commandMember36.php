<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember36 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember36_relays|null $relays The relays property
    */
    private ?CommandsPostRequestBody_commandMember36_relays $relays = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember36
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember36 {
        return new CommandsPostRequestBody_commandMember36();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'relays' => fn(ParseNode $n) => $o->setRelays($n->getObjectValue([CommandsPostRequestBody_commandMember36_relays::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the relays property value. The relays property
     * @return CommandsPostRequestBody_commandMember36_relays|null
    */
    public function getRelays(): ?CommandsPostRequestBody_commandMember36_relays {
        return $this->relays;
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
        $writer->writeObjectValue('relays', $this->getRelays());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the relays property value. The relays property
     * @param CommandsPostRequestBody_commandMember36_relays|null $value Value to set for the relays property.
    */
    public function setRelays(?CommandsPostRequestBody_commandMember36_relays $value): void {
        $this->relays = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
