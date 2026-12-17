<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes WithMeterGetResponse_terrain_geoJsonMember1, WithMeterGetResponse_terrain_geoJsonMember2, WithMeterGetResponse_terrain_geoJsonMember3, WithMeterGetResponse_terrain_geoJsonMember4, WithMeterGetResponse_terrain_geoJsonMember5, WithMeterGetResponse_terrain_geoJsonMember6, WithMeterGetResponse_terrain_geoJsonMember7, WithMeterGetResponse_terrain_geoJsonMember8, WithMeterGetResponse_terrain_geoJsonMember9
*/
class WithMeterGetResponse_terrain_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember1|null $withMeterGetResponse_terrain_geoJsonMember1 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember1 $withMeterGetResponse_terrain_geoJsonMember1 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember2|null $withMeterGetResponse_terrain_geoJsonMember2 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember2
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember2 $withMeterGetResponse_terrain_geoJsonMember2 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember3|null $withMeterGetResponse_terrain_geoJsonMember3 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember3
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember3 $withMeterGetResponse_terrain_geoJsonMember3 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember4|null $withMeterGetResponse_terrain_geoJsonMember4 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember4
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember4 $withMeterGetResponse_terrain_geoJsonMember4 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember5|null $withMeterGetResponse_terrain_geoJsonMember5 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember5
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember5 $withMeterGetResponse_terrain_geoJsonMember5 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember6|null $withMeterGetResponse_terrain_geoJsonMember6 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember6
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember6 $withMeterGetResponse_terrain_geoJsonMember6 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember7|null $withMeterGetResponse_terrain_geoJsonMember7 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember7
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember7 $withMeterGetResponse_terrain_geoJsonMember7 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember8|null $withMeterGetResponse_terrain_geoJsonMember8 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember8
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember8 $withMeterGetResponse_terrain_geoJsonMember8 = null;
    
    /**
     * @var WithMeterGetResponse_terrain_geoJsonMember9|null $withMeterGetResponse_terrain_geoJsonMember9 Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9
    */
    private ?WithMeterGetResponse_terrain_geoJsonMember9 $withMeterGetResponse_terrain_geoJsonMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithMeterGetResponse_terrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithMeterGetResponse_terrain_geoJson {
        $result = new WithMeterGetResponse_terrain_geoJson();
        $result->setWithMeterGetResponseTerrainGeoJsonMember1(new WithMeterGetResponse_terrain_geoJsonMember1());
        $result->setWithMeterGetResponseTerrainGeoJsonMember2(new WithMeterGetResponse_terrain_geoJsonMember2());
        $result->setWithMeterGetResponseTerrainGeoJsonMember3(new WithMeterGetResponse_terrain_geoJsonMember3());
        $result->setWithMeterGetResponseTerrainGeoJsonMember4(new WithMeterGetResponse_terrain_geoJsonMember4());
        $result->setWithMeterGetResponseTerrainGeoJsonMember5(new WithMeterGetResponse_terrain_geoJsonMember5());
        $result->setWithMeterGetResponseTerrainGeoJsonMember6(new WithMeterGetResponse_terrain_geoJsonMember6());
        $result->setWithMeterGetResponseTerrainGeoJsonMember7(new WithMeterGetResponse_terrain_geoJsonMember7());
        $result->setWithMeterGetResponseTerrainGeoJsonMember8(new WithMeterGetResponse_terrain_geoJsonMember8());
        $result->setWithMeterGetResponseTerrainGeoJsonMember9(new WithMeterGetResponse_terrain_geoJsonMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithMeterGetResponseTerrainGeoJsonMember1() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember2() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember3() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember4() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember5() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember6() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember7() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember8() !== null || $this->getWithMeterGetResponseTerrainGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithMeterGetResponseTerrainGeoJsonMember1(), $this->getWithMeterGetResponseTerrainGeoJsonMember2(), $this->getWithMeterGetResponseTerrainGeoJsonMember3(), $this->getWithMeterGetResponseTerrainGeoJsonMember4(), $this->getWithMeterGetResponseTerrainGeoJsonMember5(), $this->getWithMeterGetResponseTerrainGeoJsonMember6(), $this->getWithMeterGetResponseTerrainGeoJsonMember7(), $this->getWithMeterGetResponseTerrainGeoJsonMember8(), $this->getWithMeterGetResponseTerrainGeoJsonMember9());
        }
        return [];
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember1 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1
     * @return WithMeterGetResponse_terrain_geoJsonMember1|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember1(): ?WithMeterGetResponse_terrain_geoJsonMember1 {
        return $this->withMeterGetResponse_terrain_geoJsonMember1;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember2 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember2
     * @return WithMeterGetResponse_terrain_geoJsonMember2|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember2(): ?WithMeterGetResponse_terrain_geoJsonMember2 {
        return $this->withMeterGetResponse_terrain_geoJsonMember2;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember3 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember3
     * @return WithMeterGetResponse_terrain_geoJsonMember3|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember3(): ?WithMeterGetResponse_terrain_geoJsonMember3 {
        return $this->withMeterGetResponse_terrain_geoJsonMember3;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember4 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember4
     * @return WithMeterGetResponse_terrain_geoJsonMember4|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember4(): ?WithMeterGetResponse_terrain_geoJsonMember4 {
        return $this->withMeterGetResponse_terrain_geoJsonMember4;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember5 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember5
     * @return WithMeterGetResponse_terrain_geoJsonMember5|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember5(): ?WithMeterGetResponse_terrain_geoJsonMember5 {
        return $this->withMeterGetResponse_terrain_geoJsonMember5;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember6 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember6
     * @return WithMeterGetResponse_terrain_geoJsonMember6|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember6(): ?WithMeterGetResponse_terrain_geoJsonMember6 {
        return $this->withMeterGetResponse_terrain_geoJsonMember6;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember7 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember7
     * @return WithMeterGetResponse_terrain_geoJsonMember7|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember7(): ?WithMeterGetResponse_terrain_geoJsonMember7 {
        return $this->withMeterGetResponse_terrain_geoJsonMember7;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember8 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember8
     * @return WithMeterGetResponse_terrain_geoJsonMember8|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember8(): ?WithMeterGetResponse_terrain_geoJsonMember8 {
        return $this->withMeterGetResponse_terrain_geoJsonMember8;
    }

    /**
     * Gets the WithMeterGetResponse_terrain_geoJsonMember9 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9
     * @return WithMeterGetResponse_terrain_geoJsonMember9|null
    */
    public function getWithMeterGetResponseTerrainGeoJsonMember9(): ?WithMeterGetResponse_terrain_geoJsonMember9 {
        return $this->withMeterGetResponse_terrain_geoJsonMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getWithMeterGetResponseTerrainGeoJsonMember1(), $this->getWithMeterGetResponseTerrainGeoJsonMember2(), $this->getWithMeterGetResponseTerrainGeoJsonMember3(), $this->getWithMeterGetResponseTerrainGeoJsonMember4(), $this->getWithMeterGetResponseTerrainGeoJsonMember5(), $this->getWithMeterGetResponseTerrainGeoJsonMember6(), $this->getWithMeterGetResponseTerrainGeoJsonMember7(), $this->getWithMeterGetResponseTerrainGeoJsonMember8(), $this->getWithMeterGetResponseTerrainGeoJsonMember9());
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember1 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember1
     * @param WithMeterGetResponse_terrain_geoJsonMember1|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember1 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember1(?WithMeterGetResponse_terrain_geoJsonMember1 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember2 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember2
     * @param WithMeterGetResponse_terrain_geoJsonMember2|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember2 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember2(?WithMeterGetResponse_terrain_geoJsonMember2 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember3 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember3
     * @param WithMeterGetResponse_terrain_geoJsonMember3|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember3 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember3(?WithMeterGetResponse_terrain_geoJsonMember3 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember4 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember4
     * @param WithMeterGetResponse_terrain_geoJsonMember4|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember4 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember4(?WithMeterGetResponse_terrain_geoJsonMember4 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember4 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember5 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember5
     * @param WithMeterGetResponse_terrain_geoJsonMember5|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember5 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember5(?WithMeterGetResponse_terrain_geoJsonMember5 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember5 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember6 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember6
     * @param WithMeterGetResponse_terrain_geoJsonMember6|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember6 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember6(?WithMeterGetResponse_terrain_geoJsonMember6 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember6 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember7 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember7
     * @param WithMeterGetResponse_terrain_geoJsonMember7|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember7 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember7(?WithMeterGetResponse_terrain_geoJsonMember7 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember7 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember8 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember8
     * @param WithMeterGetResponse_terrain_geoJsonMember8|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember8 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember8(?WithMeterGetResponse_terrain_geoJsonMember8 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember8 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_terrain_geoJsonMember9 property value. Composed type representation for type WithMeterGetResponse_terrain_geoJsonMember9
     * @param WithMeterGetResponse_terrain_geoJsonMember9|null $value Value to set for the WithMeterGetResponse_terrain_geoJsonMember9 property.
    */
    public function setWithMeterGetResponseTerrainGeoJsonMember9(?WithMeterGetResponse_terrain_geoJsonMember9 $value): void {
        $this->withMeterGetResponse_terrain_geoJsonMember9 = $value;
    }

}
