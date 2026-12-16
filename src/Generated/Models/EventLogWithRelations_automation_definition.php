<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_automation_definitionMember1, EventLogWithRelations_automation_definitionMember2
*/
class EventLogWithRelations_automation_definition implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var EventLogWithRelations_automation_definitionMember1|null $eventLogWithRelations_automation_definitionMember1 Composed type representation for type EventLogWithRelations_automation_definitionMember1
    */
    private ?EventLogWithRelations_automation_definitionMember1 $eventLogWithRelations_automation_definitionMember1 = null;
    
    /**
     * @var EventLogWithRelations_automation_definitionMember2|null $eventLogWithRelations_automation_definitionMember2 Composed type representation for type EventLogWithRelations_automation_definitionMember2
    */
    private ?EventLogWithRelations_automation_definitionMember2 $eventLogWithRelations_automation_definitionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_automation_definition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_automation_definition {
        $result = new EventLogWithRelations_automation_definition();
        $result->setEventLogWithRelationsAutomationDefinitionMember1(new EventLogWithRelations_automation_definitionMember1());
        $result->setEventLogWithRelationsAutomationDefinitionMember2(new EventLogWithRelations_automation_definitionMember2());
        return $result;
    }

    /**
     * Gets the EventLogWithRelations_automation_definitionMember1 property value. Composed type representation for type EventLogWithRelations_automation_definitionMember1
     * @return EventLogWithRelations_automation_definitionMember1|null
    */
    public function getEventLogWithRelationsAutomationDefinitionMember1(): ?EventLogWithRelations_automation_definitionMember1 {
        return $this->eventLogWithRelations_automation_definitionMember1;
    }

    /**
     * Gets the EventLogWithRelations_automation_definitionMember2 property value. Composed type representation for type EventLogWithRelations_automation_definitionMember2
     * @return EventLogWithRelations_automation_definitionMember2|null
    */
    public function getEventLogWithRelationsAutomationDefinitionMember2(): ?EventLogWithRelations_automation_definitionMember2 {
        return $this->eventLogWithRelations_automation_definitionMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsAutomationDefinitionMember1() !== null || $this->getEventLogWithRelationsAutomationDefinitionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsAutomationDefinitionMember1(), $this->getEventLogWithRelationsAutomationDefinitionMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsAutomationDefinitionMember1(), $this->getEventLogWithRelationsAutomationDefinitionMember2());
    }

    /**
     * Sets the EventLogWithRelations_automation_definitionMember1 property value. Composed type representation for type EventLogWithRelations_automation_definitionMember1
     * @param EventLogWithRelations_automation_definitionMember1|null $value Value to set for the EventLogWithRelations_automation_definitionMember1 property.
    */
    public function setEventLogWithRelationsAutomationDefinitionMember1(?EventLogWithRelations_automation_definitionMember1 $value): void {
        $this->eventLogWithRelations_automation_definitionMember1 = $value;
    }

    /**
     * Sets the EventLogWithRelations_automation_definitionMember2 property value. Composed type representation for type EventLogWithRelations_automation_definitionMember2
     * @param EventLogWithRelations_automation_definitionMember2|null $value Value to set for the EventLogWithRelations_automation_definitionMember2 property.
    */
    public function setEventLogWithRelationsAutomationDefinitionMember2(?EventLogWithRelations_automation_definitionMember2 $value): void {
        $this->eventLogWithRelations_automation_definitionMember2 = $value;
    }

}
