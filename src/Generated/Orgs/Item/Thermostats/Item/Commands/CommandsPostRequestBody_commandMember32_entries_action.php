<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommandsPostRequestBody_commandMember32_entries_actionMember1, CommandsPostRequestBody_commandMember32_entries_actionMember2
*/
class CommandsPostRequestBody_commandMember32_entries_action implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CommandsPostRequestBody_commandMember32_entries_actionMember1|null $commandsPostRequestBody_commandMember32_entries_actionMember1 Composed type representation for type CommandsPostRequestBody_commandMember32_entries_actionMember1
    */
    private ?CommandsPostRequestBody_commandMember32_entries_actionMember1 $commandsPostRequestBody_commandMember32_entries_actionMember1 = null;
    
    /**
     * @var CommandsPostRequestBody_commandMember32_entries_actionMember2|null $commandsPostRequestBody_commandMember32_entries_actionMember2 Composed type representation for type CommandsPostRequestBody_commandMember32_entries_actionMember2
    */
    private ?CommandsPostRequestBody_commandMember32_entries_actionMember2 $commandsPostRequestBody_commandMember32_entries_actionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember32_entries_action
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember32_entries_action {
        $result = new CommandsPostRequestBody_commandMember32_entries_action();
        $result->setCommandsPostRequestBodyCommandMember32EntriesActionMember1(new CommandsPostRequestBody_commandMember32_entries_actionMember1());
        $result->setCommandsPostRequestBodyCommandMember32EntriesActionMember2(new CommandsPostRequestBody_commandMember32_entries_actionMember2());
        return $result;
    }

    /**
     * Gets the commandsPostRequestBody_commandMember32_entries_actionMember1 property value. Composed type representation for type CommandsPostRequestBody_commandMember32_entries_actionMember1
     * @return CommandsPostRequestBody_commandMember32_entries_actionMember1|null
    */
    public function getCommandsPostRequestBodyCommandMember32EntriesActionMember1(): ?CommandsPostRequestBody_commandMember32_entries_actionMember1 {
        return $this->commandsPostRequestBody_commandMember32_entries_actionMember1;
    }

    /**
     * Gets the commandsPostRequestBody_commandMember32_entries_actionMember2 property value. Composed type representation for type CommandsPostRequestBody_commandMember32_entries_actionMember2
     * @return CommandsPostRequestBody_commandMember32_entries_actionMember2|null
    */
    public function getCommandsPostRequestBodyCommandMember32EntriesActionMember2(): ?CommandsPostRequestBody_commandMember32_entries_actionMember2 {
        return $this->commandsPostRequestBody_commandMember32_entries_actionMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommandsPostRequestBodyCommandMember32EntriesActionMember1() !== null || $this->getCommandsPostRequestBodyCommandMember32EntriesActionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommandsPostRequestBodyCommandMember32EntriesActionMember1(), $this->getCommandsPostRequestBodyCommandMember32EntriesActionMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCommandsPostRequestBodyCommandMember32EntriesActionMember1(), $this->getCommandsPostRequestBodyCommandMember32EntriesActionMember2());
    }

    /**
     * Sets the commandsPostRequestBody_commandMember32_entries_actionMember1 property value. Composed type representation for type CommandsPostRequestBody_commandMember32_entries_actionMember1
     * @param CommandsPostRequestBody_commandMember32_entries_actionMember1|null $value Value to set for the commandsPostRequestBody_commandMember32_entries_actionMember1 property.
    */
    public function setCommandsPostRequestBodyCommandMember32EntriesActionMember1(?CommandsPostRequestBody_commandMember32_entries_actionMember1 $value): void {
        $this->commandsPostRequestBody_commandMember32_entries_actionMember1 = $value;
    }

    /**
     * Sets the commandsPostRequestBody_commandMember32_entries_actionMember2 property value. Composed type representation for type CommandsPostRequestBody_commandMember32_entries_actionMember2
     * @param CommandsPostRequestBody_commandMember32_entries_actionMember2|null $value Value to set for the commandsPostRequestBody_commandMember32_entries_actionMember2 property.
    */
    public function setCommandsPostRequestBodyCommandMember32EntriesActionMember2(?CommandsPostRequestBody_commandMember32_entries_actionMember2 $value): void {
        $this->commandsPostRequestBody_commandMember32_entries_actionMember2 = $value;
    }

}
