<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CommandsPostRequestBody_commandMember20_toleranceMember1, float
*/
class CommandsPostRequestBody_commandMember20_tolerance implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CommandsPostRequestBody_commandMember20_toleranceMember1|null $commandsPostRequestBody_commandMember20_toleranceMember1 Composed type representation for type CommandsPostRequestBody_commandMember20_toleranceMember1
    */
    private ?CommandsPostRequestBody_commandMember20_toleranceMember1 $commandsPostRequestBody_commandMember20_toleranceMember1 = null;
    
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsPostRequestBody_commandMember20_tolerance
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsPostRequestBody_commandMember20_tolerance {
        $result = new CommandsPostRequestBody_commandMember20_tolerance();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setCommandsPostRequestBodyCommandMember20ToleranceMember1(new CommandsPostRequestBody_commandMember20_toleranceMember1());
        }
        return $result;
    }

    /**
     * Gets the commandsPostRequestBody_commandMember20_toleranceMember1 property value. Composed type representation for type CommandsPostRequestBody_commandMember20_toleranceMember1
     * @return CommandsPostRequestBody_commandMember20_toleranceMember1|null
    */
    public function getCommandsPostRequestBodyCommandMember20ToleranceMember1(): ?CommandsPostRequestBody_commandMember20_toleranceMember1 {
        return $this->commandsPostRequestBody_commandMember20_toleranceMember1;
    }

    /**
     * Gets the double property value. Composed type representation for type float
     * @return float|null
    */
    public function getDouble(): ?float {
        return $this->double;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCommandsPostRequestBodyCommandMember20ToleranceMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCommandsPostRequestBodyCommandMember20ToleranceMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getCommandsPostRequestBodyCommandMember20ToleranceMember1());
        }
    }

    /**
     * Sets the commandsPostRequestBody_commandMember20_toleranceMember1 property value. Composed type representation for type CommandsPostRequestBody_commandMember20_toleranceMember1
     * @param CommandsPostRequestBody_commandMember20_toleranceMember1|null $value Value to set for the commandsPostRequestBody_commandMember20_toleranceMember1 property.
    */
    public function setCommandsPostRequestBodyCommandMember20ToleranceMember1(?CommandsPostRequestBody_commandMember20_toleranceMember1 $value): void {
        $this->commandsPostRequestBody_commandMember20_toleranceMember1 = $value;
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

}
