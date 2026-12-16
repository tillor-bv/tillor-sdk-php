<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommandsPostRequestBody_commandMember7_ruleMember1, CommandsPostRequestBody_commandMember7_ruleMember2
*/
class CommandsPostRequestBody_commandMember7_rule implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CommandsPostRequestBody_commandMember7_ruleMember1|null $commandsPostRequestBody_commandMember7_ruleMember1 Composed type representation for type CommandsPostRequestBody_commandMember7_ruleMember1
    */
    private ?CommandsPostRequestBody_commandMember7_ruleMember1 $commandsPostRequestBody_commandMember7_ruleMember1 = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember7_ruleMember2|null $commandsPostRequestBody_commandMember7_ruleMember2 Composed type representation for type CommandsPostRequestBody_commandMember7_ruleMember2
    */
    private ?CommandsPostRequestBody_commandMember7_ruleMember2 $commandsPostRequestBody_commandMember7_ruleMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember7_rule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember7_rule {
        $result = new CommandsPostRequestBody_commandMember7_rule();
        $result->setCommandsPostRequestBodyCommandMember7RuleMember1(new CommandsPostRequestBody_commandMember7_ruleMember1());
        $result->setCommandsPostRequestBodyCommandMember7RuleMember2(new CommandsPostRequestBody_commandMember7_ruleMember2());
        return $result;
    }

    /**
     * Gets the commandsPostRequestBody_commandMember7_ruleMember1 property value. Composed type representation for type CommandsPostRequestBody_commandMember7_ruleMember1
     * @return CommandsPostRequestBody_commandMember7_ruleMember1|null
    */
    public function getCommandsPostRequestBodyCommandMember7RuleMember1(): ?CommandsPostRequestBody_commandMember7_ruleMember1 {
        return $this->commandsPostRequestBody_commandMember7_ruleMember1;
    }

    /**
     * Gets the commandsPostRequestBody_commandMember7_ruleMember2 property value. Composed type representation for type CommandsPostRequestBody_commandMember7_ruleMember2
     * @return CommandsPostRequestBody_commandMember7_ruleMember2|null
    */
    public function getCommandsPostRequestBodyCommandMember7RuleMember2(): ?CommandsPostRequestBody_commandMember7_ruleMember2 {
        return $this->commandsPostRequestBody_commandMember7_ruleMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommandsPostRequestBodyCommandMember7RuleMember1() !== null || $this->getCommandsPostRequestBodyCommandMember7RuleMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommandsPostRequestBodyCommandMember7RuleMember1(), $this->getCommandsPostRequestBodyCommandMember7RuleMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCommandsPostRequestBodyCommandMember7RuleMember1(), $this->getCommandsPostRequestBodyCommandMember7RuleMember2());
    }

    /**
     * Sets the commandsPostRequestBody_commandMember7_ruleMember1 property value. Composed type representation for type CommandsPostRequestBody_commandMember7_ruleMember1
     * @param CommandsPostRequestBody_commandMember7_ruleMember1|null $value Value to set for the commandsPostRequestBody_commandMember7_ruleMember1 property.
    */
    public function setCommandsPostRequestBodyCommandMember7RuleMember1(?CommandsPostRequestBody_commandMember7_ruleMember1 $value): void {
        $this->commandsPostRequestBody_commandMember7_ruleMember1 = $value;
    }

    /**
     * Sets the commandsPostRequestBody_commandMember7_ruleMember2 property value. Composed type representation for type CommandsPostRequestBody_commandMember7_ruleMember2
     * @param CommandsPostRequestBody_commandMember7_ruleMember2|null $value Value to set for the commandsPostRequestBody_commandMember7_ruleMember2 property.
    */
    public function setCommandsPostRequestBodyCommandMember7RuleMember2(?CommandsPostRequestBody_commandMember7_ruleMember2 $value): void {
        $this->commandsPostRequestBody_commandMember7_ruleMember2 = $value;
    }

}
