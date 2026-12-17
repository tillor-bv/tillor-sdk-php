<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1, WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2, WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3, WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4, WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5, WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6, WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7
*/
class WithMeterGetResponse_terrain_geoJsonMember9_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1|null $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1 $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2|null $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2 $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3|null $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3 $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4|null $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4 $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5|null $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5 $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6|null $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6 $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7|null $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7 $withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithMeterGetResponse_terrain_geoJsonMember9_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithMeterGetResponse_terrain_geoJsonMember9_features_geometry {
        $result = new WithMeterGetResponse_terrain_geoJsonMember9_features_geometry();
        $result->setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember1(new WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1());
        $result->setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember2(new WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2());
        $result->setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember3(new WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3());
        $result->setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember4(new WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4());
        $result->setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember5(new WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5());
        $result->setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember6(new WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6());
        $result->setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember7(new WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember1() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember2() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember3() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember4() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember5() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember6() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1
     * @return WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember1(): ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1 {
        return $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2
     * @return WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember2(): ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2 {
        return $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3
     * @return WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember3(): ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3 {
        return $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4
     * @return WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember4(): ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4 {
        return $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5
     * @return WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember5(): ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5 {
        return $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6
     * @return WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember6(): ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6 {
        return $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7
     * @return WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember7(): ?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7 {
        return $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember7());
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1
     * @param WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember1(?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember1 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2
     * @param WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember2(?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember2 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3
     * @param WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember3(?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember3 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4
     * @param WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember4(?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember4 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5
     * @param WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember5(?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember5 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6
     * @param WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember6(?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember6 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7
     * @param WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember9FeaturesGeometryMember7(?WithMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember9_features_geometryMember7 = $value;
    }

}
