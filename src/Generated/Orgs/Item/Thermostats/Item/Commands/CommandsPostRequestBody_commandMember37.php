<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsPostRequestBody_commandMember37 implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember37_permission|null $permission The permission property
    */
    private ?CommandsPostRequestBody_commandMember37_permission $permission = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember37
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember37 {
        return new CommandsPostRequestBody_commandMember37();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'permission' => fn(ParseNode $n) => $o->setPermission($n->getEnumValue(CommandsPostRequestBody_commandMember37_permission::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the permission property value. The permission property
     * @return CommandsPostRequestBody_commandMember37_permission|null
    */
    public function getPermission(): ?CommandsPostRequestBody_commandMember37_permission {
        return $this->permission;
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
        $writer->writeEnumValue('permission', $this->getPermission());
        $writer->writeStringValue('type', $this->getType());
    }

    /**
     * Sets the permission property value. The permission property
     * @param CommandsPostRequestBody_commandMember37_permission|null $value Value to set for the permission property.
    */
    public function setPermission(?CommandsPostRequestBody_commandMember37_permission $value): void {
        $this->permission = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
