<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_occupation_rentPeriodMember1, EventLogWithRelations_occupation_rentPeriodMember2
*/
class EventLogWithRelations_occupation_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var EventLogWithRelations_occupation_rentPeriodMember1|null $eventLogWithRelations_occupation_rentPeriodMember1 Composed type representation for type EventLogWithRelations_occupation_rentPeriodMember1
    */
    private ?EventLogWithRelations_occupation_rentPeriodMember1 $eventLogWithRelations_occupation_rentPeriodMember1 = null;
    
    /**
     * @var EventLogWithRelations_occupation_rentPeriodMember2|null $eventLogWithRelations_occupation_rentPeriodMember2 Composed type representation for type EventLogWithRelations_occupation_rentPeriodMember2
    */
    private ?EventLogWithRelations_occupation_rentPeriodMember2 $eventLogWithRelations_occupation_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_occupation_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_occupation_rentPeriod {
        $result = new EventLogWithRelations_occupation_rentPeriod();
        $result->setEventLogWithRelationsOccupationRentPeriodMember1(new EventLogWithRelations_occupation_rentPeriodMember1());
        $result->setEventLogWithRelationsOccupationRentPeriodMember2(new EventLogWithRelations_occupation_rentPeriodMember2());
        return $result;
    }

    /**
     * Gets the EventLogWithRelations_occupation_rentPeriodMember1 property value. Composed type representation for type EventLogWithRelations_occupation_rentPeriodMember1
     * @return EventLogWithRelations_occupation_rentPeriodMember1|null
    */
    public function getEventLogWithRelationsOccupationRentPeriodMember1(): ?EventLogWithRelations_occupation_rentPeriodMember1 {
        return $this->eventLogWithRelations_occupation_rentPeriodMember1;
    }

    /**
     * Gets the EventLogWithRelations_occupation_rentPeriodMember2 property value. Composed type representation for type EventLogWithRelations_occupation_rentPeriodMember2
     * @return EventLogWithRelations_occupation_rentPeriodMember2|null
    */
    public function getEventLogWithRelationsOccupationRentPeriodMember2(): ?EventLogWithRelations_occupation_rentPeriodMember2 {
        return $this->eventLogWithRelations_occupation_rentPeriodMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsOccupationRentPeriodMember1() !== null || $this->getEventLogWithRelationsOccupationRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsOccupationRentPeriodMember1(), $this->getEventLogWithRelationsOccupationRentPeriodMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsOccupationRentPeriodMember1(), $this->getEventLogWithRelationsOccupationRentPeriodMember2());
    }

    /**
     * Sets the EventLogWithRelations_occupation_rentPeriodMember1 property value. Composed type representation for type EventLogWithRelations_occupation_rentPeriodMember1
     * @param EventLogWithRelations_occupation_rentPeriodMember1|null $value Value to set for the EventLogWithRelations_occupation_rentPeriodMember1 property.
    */
    public function setEventLogWithRelationsOccupationRentPeriodMember1(?EventLogWithRelations_occupation_rentPeriodMember1 $value): void {
        $this->eventLogWithRelations_occupation_rentPeriodMember1 = $value;
    }

    /**
     * Sets the EventLogWithRelations_occupation_rentPeriodMember2 property value. Composed type representation for type EventLogWithRelations_occupation_rentPeriodMember2
     * @param EventLogWithRelations_occupation_rentPeriodMember2|null $value Value to set for the EventLogWithRelations_occupation_rentPeriodMember2 property.
    */
    public function setEventLogWithRelationsOccupationRentPeriodMember2(?EventLogWithRelations_occupation_rentPeriodMember2 $value): void {
        $this->eventLogWithRelations_occupation_rentPeriodMember2 = $value;
    }

}
