<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5, EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries {
        $result = new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries();
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setEventLogWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?EventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->eventLogWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
