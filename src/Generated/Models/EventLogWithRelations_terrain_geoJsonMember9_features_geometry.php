<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7
*/
class EventLogWithRelations_terrain_geoJsonMember9_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_terrain_geoJsonMember9_features_geometry {
        $result = new EventLogWithRelations_terrain_geoJsonMember9_features_geometry();
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7());
        return $result;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7());
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember1 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember2 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember3 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember4 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember5 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember6 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7 = $value;
    }

}
