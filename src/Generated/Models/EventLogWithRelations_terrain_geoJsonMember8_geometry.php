<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_terrain_geoJsonMember8_geometryMember1, EventLogWithRelations_terrain_geoJsonMember8_geometryMember2, EventLogWithRelations_terrain_geoJsonMember8_geometryMember3, EventLogWithRelations_terrain_geoJsonMember8_geometryMember4, EventLogWithRelations_terrain_geoJsonMember8_geometryMember5, EventLogWithRelations_terrain_geoJsonMember8_geometryMember6, EventLogWithRelations_terrain_geoJsonMember8_geometryMember7
*/
class EventLogWithRelations_terrain_geoJsonMember8_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var EventLogWithRelations_terrain_geoJsonMember8_geometryMember1|null $eventLogWithRelations_terrain_geoJsonMember8_geometryMember1 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember1
    */
    private ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember1 $eventLogWithRelations_terrain_geoJsonMember8_geometryMember1 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember8_geometryMember2|null $eventLogWithRelations_terrain_geoJsonMember8_geometryMember2 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember2
    */
    private ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember2 $eventLogWithRelations_terrain_geoJsonMember8_geometryMember2 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember8_geometryMember3|null $eventLogWithRelations_terrain_geoJsonMember8_geometryMember3 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember3
    */
    private ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember3 $eventLogWithRelations_terrain_geoJsonMember8_geometryMember3 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember8_geometryMember4|null $eventLogWithRelations_terrain_geoJsonMember8_geometryMember4 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember4
    */
    private ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember4 $eventLogWithRelations_terrain_geoJsonMember8_geometryMember4 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember8_geometryMember5|null $eventLogWithRelations_terrain_geoJsonMember8_geometryMember5 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember5
    */
    private ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember5 $eventLogWithRelations_terrain_geoJsonMember8_geometryMember5 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember8_geometryMember6|null $eventLogWithRelations_terrain_geoJsonMember8_geometryMember6 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember6
    */
    private ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember6 $eventLogWithRelations_terrain_geoJsonMember8_geometryMember6 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember8_geometryMember7|null $eventLogWithRelations_terrain_geoJsonMember8_geometryMember7 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember7
    */
    private ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember7 $eventLogWithRelations_terrain_geoJsonMember8_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_terrain_geoJsonMember8_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_terrain_geoJsonMember8_geometry {
        $result = new EventLogWithRelations_terrain_geoJsonMember8_geometry();
        $result->setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember1(new EventLogWithRelations_terrain_geoJsonMember8_geometryMember1());
        $result->setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember2(new EventLogWithRelations_terrain_geoJsonMember8_geometryMember2());
        $result->setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember3(new EventLogWithRelations_terrain_geoJsonMember8_geometryMember3());
        $result->setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember4(new EventLogWithRelations_terrain_geoJsonMember8_geometryMember4());
        $result->setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember5(new EventLogWithRelations_terrain_geoJsonMember8_geometryMember5());
        $result->setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember6(new EventLogWithRelations_terrain_geoJsonMember8_geometryMember6());
        $result->setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember7(new EventLogWithRelations_terrain_geoJsonMember8_geometryMember7());
        return $result;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember1
     * @return EventLogWithRelations_terrain_geoJsonMember8_geometryMember1|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember1(): ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember1 {
        return $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember1;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember2
     * @return EventLogWithRelations_terrain_geoJsonMember8_geometryMember2|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember2(): ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember2 {
        return $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember2;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember3
     * @return EventLogWithRelations_terrain_geoJsonMember8_geometryMember3|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember3(): ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember3 {
        return $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember3;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember4
     * @return EventLogWithRelations_terrain_geoJsonMember8_geometryMember4|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember4(): ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember4 {
        return $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember4;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember5
     * @return EventLogWithRelations_terrain_geoJsonMember8_geometryMember5|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember5(): ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember5 {
        return $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember5;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember6
     * @return EventLogWithRelations_terrain_geoJsonMember8_geometryMember6|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember6(): ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember6 {
        return $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember6;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember7
     * @return EventLogWithRelations_terrain_geoJsonMember8_geometryMember7|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember7(): ?EventLogWithRelations_terrain_geoJsonMember8_geometryMember7 {
        return $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember7;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember1() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember2() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember3() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember4() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember5() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember6() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember4(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember5(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember6(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember7());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember4(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember5(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember6(), $this->getEventLogWithRelationsTerrainGeoJsonMember8GeometryMember7());
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember1
     * @param EventLogWithRelations_terrain_geoJsonMember8_geometryMember1|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember8_geometryMember1 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember1(?EventLogWithRelations_terrain_geoJsonMember8_geometryMember1 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember1 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember2
     * @param EventLogWithRelations_terrain_geoJsonMember8_geometryMember2|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember8_geometryMember2 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember2(?EventLogWithRelations_terrain_geoJsonMember8_geometryMember2 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember2 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember3
     * @param EventLogWithRelations_terrain_geoJsonMember8_geometryMember3|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember8_geometryMember3 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember3(?EventLogWithRelations_terrain_geoJsonMember8_geometryMember3 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember3 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember4
     * @param EventLogWithRelations_terrain_geoJsonMember8_geometryMember4|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember8_geometryMember4 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember4(?EventLogWithRelations_terrain_geoJsonMember8_geometryMember4 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember4 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember5
     * @param EventLogWithRelations_terrain_geoJsonMember8_geometryMember5|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember8_geometryMember5 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember5(?EventLogWithRelations_terrain_geoJsonMember8_geometryMember5 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember5 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember6
     * @param EventLogWithRelations_terrain_geoJsonMember8_geometryMember6|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember8_geometryMember6 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember6(?EventLogWithRelations_terrain_geoJsonMember8_geometryMember6 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember6 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember8_geometryMember7
     * @param EventLogWithRelations_terrain_geoJsonMember8_geometryMember7|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember8_geometryMember7 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember8GeometryMember7(?EventLogWithRelations_terrain_geoJsonMember8_geometryMember7 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember8_geometryMember7 = $value;
    }

}
