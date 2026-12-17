<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometries {
        $result = new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometries();
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
