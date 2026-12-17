<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6, MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7
*/
class MetersGetResponse_items_terrain_geoJsonMember9_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7|null $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7 $metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersGetResponse_items_terrain_geoJsonMember9_features_geometry {
        $result = new MetersGetResponse_items_terrain_geoJsonMember9_features_geometry();
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember1(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember2(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember3(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember4(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember5(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember6(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7(new MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember1() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember2() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember3() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember4() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember5() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember6() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember1(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember2(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember3(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember4(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember5(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember6(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7
     * @return MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7(): ?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7());
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember1(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember1 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember2(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember2 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember3(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember3 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember4(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember4 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember5(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember5 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember6(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember6 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7
     * @param MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9FeaturesGeometryMember7(?MetersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9_features_geometryMember7 = $value;
    }

}
