<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember29 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember29_groups|null $groups The groups property
    */
    private ?CommandsPostRequestBody_commandMember29_groups $groups = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember29
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember29 {
        return new CommandsPostRequestBody_commandMember29();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'groups' => fn(ParseNode $n) => $o->setGroups($n->getObjectValue([CommandsPostRequestBody_commandMember29_groups::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the groups property value. The groups property
     * @return CommandsPostRequestBody_commandMember29_groups|null
    */
    public function getGroups(): ?CommandsPostRequestBody_commandMember29_groups {
        return $this->groups;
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
        $writer->writeObjectValue('groups', $this->getGroups());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the groups property value. The groups property
     * @param CommandsPostRequestBody_commandMember29_groups|null $value Value to set for the groups property.
    */
    public function setGroups(?CommandsPostRequestBody_commandMember29_groups $value): void {
        $this->groups = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
