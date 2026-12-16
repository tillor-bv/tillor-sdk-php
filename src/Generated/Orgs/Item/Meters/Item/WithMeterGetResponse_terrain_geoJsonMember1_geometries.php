<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1, WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2, WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3, WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4, WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5, WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6
*/
class WithMeterGetResponse_terrain_geoJsonMember1_geometries implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1|null $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember1 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1 $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember1 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2|null $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember2 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2 $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember2 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3|null $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember3 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3 $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember3 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4|null $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember4 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4 $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember4 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5|null $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember5 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5 $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember5 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6|null $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember6 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6 $withMeterGetResponse_terrain_geoJsonMember1_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithMeterGetResponse_terrain_geoJsonMember1_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithMeterGetResponse_terrain_geoJsonMember1_geometries {
        $result = new WithMeterGetResponse_terrain_geoJsonMember1_geometries();
        $result->setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember1(new WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1());
        $result->setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember2(new WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2());
        $result->setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember3(new WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3());
        $result->setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember4(new WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4());
        $result->setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember5(new WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5());
        $result->setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember6(new WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember1() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember2() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember3() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember4() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember5() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember1(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember2(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember3(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember4(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember5(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1
     * @return WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember1(): ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1 {
        return $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember1;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2
     * @return WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember2(): ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2 {
        return $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember2;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3
     * @return WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember3(): ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3 {
        return $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember3;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4
     * @return WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember4(): ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4 {
        return $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember4;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5
     * @return WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember5(): ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5 {
        return $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember5;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6
     * @return WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember6(): ?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6 {
        return $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember1(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember2(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember3(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember4(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember5(), $this->getWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember6());
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1
     * @param WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember1(?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember1 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember1 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2
     * @param WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember2(?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember2 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember2 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3
     * @param WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember3(?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember3 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember3 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4
     * @param WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember4(?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember4 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember4 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5
     * @param WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember5(?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember5 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember5 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6
     * @param WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember1GeometriesMember6(?WithMeterGetResponse_terrain_geoJsonMember1_geometriesMember6 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember1_geometriesMember6 = $value;
    }

}
