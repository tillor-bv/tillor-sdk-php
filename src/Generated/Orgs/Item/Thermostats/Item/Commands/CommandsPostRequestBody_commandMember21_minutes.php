<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommandsPostRequestBody_commandMember21_minutesMember1, int
*/
class CommandsPostRequestBody_commandMember21_minutes implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CommandsPostRequestBody_commandMember21_minutesMember1|null $commandsPostRequestBody_commandMember21_minutesMember1 Composed type representation for type CommandsPostRequestBody_commandMember21_minutesMember1
    */
    private ?CommandsPostRequestBody_commandMember21_minutesMember1 $commandsPostRequestBody_commandMember21_minutesMember1 = null;
    
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember21_minutes
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember21_minutes {
        $result = new CommandsPostRequestBody_commandMember21_minutes();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setCommandsPostRequestBodyCommandMember21MinutesMember1(new CommandsPostRequestBody_commandMember21_minutesMember1());
        }
        return $result;
    }

    /**
     * Gets the commandsPostRequestBody_commandMember21_minutesMember1 property value. Composed type representation for type CommandsPostRequestBody_commandMember21_minutesMember1
     * @return CommandsPostRequestBody_commandMember21_minutesMember1|null
    */
    public function getCommandsPostRequestBodyCommandMember21MinutesMember1(): ?CommandsPostRequestBody_commandMember21_minutesMember1 {
        return $this->commandsPostRequestBody_commandMember21_minutesMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommandsPostRequestBodyCommandMember21MinutesMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommandsPostRequestBodyCommandMember21MinutesMember1());
        }
        return [];
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        return $this->integer;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getCommandsPostRequestBodyCommandMember21MinutesMember1());
        }
    }

    /**
     * Sets the commandsPostRequestBody_commandMember21_minutesMember1 property value. Composed type representation for type CommandsPostRequestBody_commandMember21_minutesMember1
     * @param CommandsPostRequestBody_commandMember21_minutesMember1|null $value Value to set for the commandsPostRequestBody_commandMember21_minutesMember1 property.
    */
    public function setCommandsPostRequestBodyCommandMember21MinutesMember1(?CommandsPostRequestBody_commandMember21_minutesMember1 $value): void {
        $this->commandsPostRequestBody_commandMember21_minutesMember1 = $value;
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

}
