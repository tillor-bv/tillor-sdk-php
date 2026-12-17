<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_terrain_geoJsonMember1, EventLogWithRelations_terrain_geoJsonMember2, EventLogWithRelations_terrain_geoJsonMember3, EventLogWithRelations_terrain_geoJsonMember4, EventLogWithRelations_terrain_geoJsonMember5, EventLogWithRelations_terrain_geoJsonMember6, EventLogWithRelations_terrain_geoJsonMember7, EventLogWithRelations_terrain_geoJsonMember8, EventLogWithRelations_terrain_geoJsonMember9
*/
class EventLogWithRelations_terrain_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var EventLogWithRelations_terrain_geoJsonMember1|null $eventLogWithRelations_terrain_geoJsonMember1 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember1
    */
    private ?EventLogWithRelations_terrain_geoJsonMember1 $eventLogWithRelations_terrain_geoJsonMember1 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember2|null $eventLogWithRelations_terrain_geoJsonMember2 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember2
    */
    private ?EventLogWithRelations_terrain_geoJsonMember2 $eventLogWithRelations_terrain_geoJsonMember2 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember3|null $eventLogWithRelations_terrain_geoJsonMember3 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember3
    */
    private ?EventLogWithRelations_terrain_geoJsonMember3 $eventLogWithRelations_terrain_geoJsonMember3 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember4|null $eventLogWithRelations_terrain_geoJsonMember4 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember4
    */
    private ?EventLogWithRelations_terrain_geoJsonMember4 $eventLogWithRelations_terrain_geoJsonMember4 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember5|null $eventLogWithRelations_terrain_geoJsonMember5 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember5
    */
    private ?EventLogWithRelations_terrain_geoJsonMember5 $eventLogWithRelations_terrain_geoJsonMember5 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember6|null $eventLogWithRelations_terrain_geoJsonMember6 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember6
    */
    private ?EventLogWithRelations_terrain_geoJsonMember6 $eventLogWithRelations_terrain_geoJsonMember6 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember7|null $eventLogWithRelations_terrain_geoJsonMember7 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember7
    */
    private ?EventLogWithRelations_terrain_geoJsonMember7 $eventLogWithRelations_terrain_geoJsonMember7 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember8|null $eventLogWithRelations_terrain_geoJsonMember8 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8
    */
    private ?EventLogWithRelations_terrain_geoJsonMember8 $eventLogWithRelations_terrain_geoJsonMember8 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9|null $eventLogWithRelations_terrain_geoJsonMember9 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9 $eventLogWithRelations_terrain_geoJsonMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_terrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_terrain_geoJson {
        $result = new EventLogWithRelations_terrain_geoJson();
        $result->setEventLogWithRelationsTerrainGeoJsonMember1(new EventLogWithRelations_terrain_geoJsonMember1());
        $result->setEventLogWithRelationsTerrainGeoJsonMember2(new EventLogWithRelations_terrain_geoJsonMember2());
        $result->setEventLogWithRelationsTerrainGeoJsonMember3(new EventLogWithRelations_terrain_geoJsonMember3());
        $result->setEventLogWithRelationsTerrainGeoJsonMember4(new EventLogWithRelations_terrain_geoJsonMember4());
        $result->setEventLogWithRelationsTerrainGeoJsonMember5(new EventLogWithRelations_terrain_geoJsonMember5());
        $result->setEventLogWithRelationsTerrainGeoJsonMember6(new EventLogWithRelations_terrain_geoJsonMember6());
        $result->setEventLogWithRelationsTerrainGeoJsonMember7(new EventLogWithRelations_terrain_geoJsonMember7());
        $result->setEventLogWithRelationsTerrainGeoJsonMember8(new EventLogWithRelations_terrain_geoJsonMember8());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9(new EventLogWithRelations_terrain_geoJsonMember9());
        return $result;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember1 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember1
     * @return EventLogWithRelations_terrain_geoJsonMember1|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember1(): ?EventLogWithRelations_terrain_geoJsonMember1 {
        return $this->eventLogWithRelations_terrain_geoJsonMember1;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember2 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember2
     * @return EventLogWithRelations_terrain_geoJsonMember2|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember2(): ?EventLogWithRelations_terrain_geoJsonMember2 {
        return $this->eventLogWithRelations_terrain_geoJsonMember2;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember3 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember3
     * @return EventLogWithRelations_terrain_geoJsonMember3|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember3(): ?EventLogWithRelations_terrain_geoJsonMember3 {
        return $this->eventLogWithRelations_terrain_geoJsonMember3;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember4 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember4
     * @return EventLogWithRelations_terrain_geoJsonMember4|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember4(): ?EventLogWithRelations_terrain_geoJsonMember4 {
        return $this->eventLogWithRelations_terrain_geoJsonMember4;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember5 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember5
     * @return EventLogWithRelations_terrain_geoJsonMember5|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember5(): ?EventLogWithRelations_terrain_geoJsonMember5 {
        return $this->eventLogWithRelations_terrain_geoJsonMember5;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember6 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember6
     * @return EventLogWithRelations_terrain_geoJsonMember6|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember6(): ?EventLogWithRelations_terrain_geoJsonMember6 {
        return $this->eventLogWithRelations_terrain_geoJsonMember6;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember7 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember7
     * @return EventLogWithRelations_terrain_geoJsonMember7|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember7(): ?EventLogWithRelations_terrain_geoJsonMember7 {
        return $this->eventLogWithRelations_terrain_geoJsonMember7;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember8 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8
     * @return EventLogWithRelations_terrain_geoJsonMember8|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember8(): ?EventLogWithRelations_terrain_geoJsonMember8 {
        return $this->eventLogWithRelations_terrain_geoJsonMember8;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9
     * @return EventLogWithRelations_terrain_geoJsonMember9|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9(): ?EventLogWithRelations_terrain_geoJsonMember9 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsTerrainGeoJsonMember1() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember2() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember3() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember4() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember5() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember6() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember7() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember8() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsTerrainGeoJsonMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember4(), $this->getEventLogWithRelationsTerrainGeoJsonMember5(), $this->getEventLogWithRelationsTerrainGeoJsonMember6(), $this->getEventLogWithRelationsTerrainGeoJsonMember7(), $this->getEventLogWithRelationsTerrainGeoJsonMember8(), $this->getEventLogWithRelationsTerrainGeoJsonMember9());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsTerrainGeoJsonMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember4(), $this->getEventLogWithRelationsTerrainGeoJsonMember5(), $this->getEventLogWithRelationsTerrainGeoJsonMember6(), $this->getEventLogWithRelationsTerrainGeoJsonMember7(), $this->getEventLogWithRelationsTerrainGeoJsonMember8(), $this->getEventLogWithRelationsTerrainGeoJsonMember9());
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember1 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember1
     * @param EventLogWithRelations_terrain_geoJsonMember1|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember1 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember1(?EventLogWithRelations_terrain_geoJsonMember1 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember2 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember2
     * @param EventLogWithRelations_terrain_geoJsonMember2|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember2 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember2(?EventLogWithRelations_terrain_geoJsonMember2 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember3 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember3
     * @param EventLogWithRelations_terrain_geoJsonMember3|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember3 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember3(?EventLogWithRelations_terrain_geoJsonMember3 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember4 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember4
     * @param EventLogWithRelations_terrain_geoJsonMember4|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember4 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember4(?EventLogWithRelations_terrain_geoJsonMember4 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember4 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember5 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember5
     * @param EventLogWithRelations_terrain_geoJsonMember5|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember5 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember5(?EventLogWithRelations_terrain_geoJsonMember5 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember5 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember6 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember6
     * @param EventLogWithRelations_terrain_geoJsonMember6|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember6 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember6(?EventLogWithRelations_terrain_geoJsonMember6 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember6 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember7 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember7
     * @param EventLogWithRelations_terrain_geoJsonMember7|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember7 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember7(?EventLogWithRelations_terrain_geoJsonMember7 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember7 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember8 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8
     * @param EventLogWithRelations_terrain_geoJsonMember8|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember8 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember8(?EventLogWithRelations_terrain_geoJsonMember8 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember8 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9
     * @param EventLogWithRelations_terrain_geoJsonMember9|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9(?EventLogWithRelations_terrain_geoJsonMember9 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9 = $value;
    }

}
