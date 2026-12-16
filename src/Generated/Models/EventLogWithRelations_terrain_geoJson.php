<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_terrain_geoJsonMember1, EventLogWithRelations_terrain_geoJsonMember2, EventLogWithRelations_terrain_geoJsonMember3, EventLogWithRelations_terrain_geoJsonMember4
*/
class EventLogWithRelations_terrain_geoJson implements ComposedTypeWrapper, Parsable 
{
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsTerrainGeoJsonMember1() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember2() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember3() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsTerrainGeoJsonMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember4());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsTerrainGeoJsonMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember4());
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

}
