<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember25 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember25_action|null $action The action property
    */
    private ?CommandsPostRequestBody_commandMember25_action $action = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var bool|null $inverted The inverted property
    */
    private ?bool $inverted = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember25
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember25 {
        return new CommandsPostRequestBody_commandMember25();
    }

    /**
     * Gets the action property value. The action property
     * @return CommandsPostRequestBody_commandMember25_action|null
    */
    public function getAction(): ?CommandsPostRequestBody_commandMember25_action {
        return $this->action;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getObjectValue([CommandsPostRequestBody_commandMember25_action::class, 'createFromDiscriminatorValue'])),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'inverted' => fn(ParseNode $n) => $o->setInverted($n->getBooleanValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the inverted property value. The inverted property
     * @return bool|null
    */
    public function getInverted(): ?bool {
        return $this->inverted;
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
        $writer->writeObjectValue('action', $this->getAction());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeBooleanValue('inverted', $this->getInverted());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the action property value. The action property
     * @param CommandsPostRequestBody_commandMember25_action|null $value Value to set for the action property.
    */
    public function setAction(?CommandsPostRequestBody_commandMember25_action $value): void {
        $this->action = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the inverted property value. The inverted property
     * @param bool|null $value Value to set for the inverted property.
    */
    public function setInverted(?bool $value): void {
        $this->inverted = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
