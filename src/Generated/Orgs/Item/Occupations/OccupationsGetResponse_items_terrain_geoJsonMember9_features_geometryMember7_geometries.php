<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1, OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2, OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3, OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4, OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5, OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometries {
        $result = new OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometries();
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?OccupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
