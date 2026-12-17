<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember32_entries implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember32_entries_action|null $action The action property
    */
    private ?CommandsPostRequestBody_commandMember32_entries_action $action = null;
    
    /**
     * @var string|null $code The code property
    */
    private ?string $code = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var int|null $slot The slot property
    */
    private ?int $slot = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember32_entries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember32_entries {
        return new CommandsPostRequestBody_commandMember32_entries();
    }

    /**
     * Gets the action property value. The action property
     * @return CommandsPostRequestBody_commandMember32_entries_action|null
    */
    public function getAction(): ?CommandsPostRequestBody_commandMember32_entries_action {
        return $this->action;
    }

    /**
     * Gets the code property value. The code property
     * @return string|null
    */
    public function getCode(): ?string {
        return $this->code;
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
            'action' => fn(ParseNode $n) => $o->setAction($n->getObjectValue([CommandsPostRequestBody_commandMember32_entries_action::class, 'createFromDiscriminatorValue'])),
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'slot' => fn(ParseNode $n) => $o->setSlot($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the slot property value. The slot property
     * @return int|null
    */
    public function getSlot(): ?int {
        return $this->slot;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('action', $this->getAction());
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeIntegerValue('slot', $this->getSlot());
    }

    /**
     * Sets the action property value. The action property
     * @param CommandsPostRequestBody_commandMember32_entries_action|null $value Value to set for the action property.
    */
    public function setAction(?CommandsPostRequestBody_commandMember32_entries_action $value): void {
        $this->action = $value;
    }

    /**
     * Sets the code property value. The code property
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->code = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the slot property value. The slot property
     * @param int|null $value Value to set for the slot property.
    */
    public function setSlot(?int $value): void {
        $this->slot = $value;
    }

}
