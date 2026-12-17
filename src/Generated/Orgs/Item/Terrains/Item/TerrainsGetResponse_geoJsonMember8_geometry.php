<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsGetResponse_geoJsonMember8_geometryMember1, TerrainsGetResponse_geoJsonMember8_geometryMember2, TerrainsGetResponse_geoJsonMember8_geometryMember3, TerrainsGetResponse_geoJsonMember8_geometryMember4, TerrainsGetResponse_geoJsonMember8_geometryMember5, TerrainsGetResponse_geoJsonMember8_geometryMember6, TerrainsGetResponse_geoJsonMember8_geometryMember7
*/
class TerrainsGetResponse_geoJsonMember8_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsGetResponse_geoJsonMember8_geometryMember1|null $terrainsGetResponse_geoJsonMember8_geometryMember1 Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember1
    */
    private ?TerrainsGetResponse_geoJsonMember8_geometryMember1 $terrainsGetResponse_geoJsonMember8_geometryMember1 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember8_geometryMember2|null $terrainsGetResponse_geoJsonMember8_geometryMember2 Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember2
    */
    private ?TerrainsGetResponse_geoJsonMember8_geometryMember2 $terrainsGetResponse_geoJsonMember8_geometryMember2 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember8_geometryMember3|null $terrainsGetResponse_geoJsonMember8_geometryMember3 Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember3
    */
    private ?TerrainsGetResponse_geoJsonMember8_geometryMember3 $terrainsGetResponse_geoJsonMember8_geometryMember3 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember8_geometryMember4|null $terrainsGetResponse_geoJsonMember8_geometryMember4 Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember4
    */
    private ?TerrainsGetResponse_geoJsonMember8_geometryMember4 $terrainsGetResponse_geoJsonMember8_geometryMember4 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember8_geometryMember5|null $terrainsGetResponse_geoJsonMember8_geometryMember5 Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember5
    */
    private ?TerrainsGetResponse_geoJsonMember8_geometryMember5 $terrainsGetResponse_geoJsonMember8_geometryMember5 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember8_geometryMember6|null $terrainsGetResponse_geoJsonMember8_geometryMember6 Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember6
    */
    private ?TerrainsGetResponse_geoJsonMember8_geometryMember6 $terrainsGetResponse_geoJsonMember8_geometryMember6 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember8_geometryMember7|null $terrainsGetResponse_geoJsonMember8_geometryMember7 Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember7
    */
    private ?TerrainsGetResponse_geoJsonMember8_geometryMember7 $terrainsGetResponse_geoJsonMember8_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsGetResponse_geoJsonMember8_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsGetResponse_geoJsonMember8_geometry {
        $result = new TerrainsGetResponse_geoJsonMember8_geometry();
        $result->setTerrainsGetResponseGeoJsonMember8GeometryMember1(new TerrainsGetResponse_geoJsonMember8_geometryMember1());
        $result->setTerrainsGetResponseGeoJsonMember8GeometryMember2(new TerrainsGetResponse_geoJsonMember8_geometryMember2());
        $result->setTerrainsGetResponseGeoJsonMember8GeometryMember3(new TerrainsGetResponse_geoJsonMember8_geometryMember3());
        $result->setTerrainsGetResponseGeoJsonMember8GeometryMember4(new TerrainsGetResponse_geoJsonMember8_geometryMember4());
        $result->setTerrainsGetResponseGeoJsonMember8GeometryMember5(new TerrainsGetResponse_geoJsonMember8_geometryMember5());
        $result->setTerrainsGetResponseGeoJsonMember8GeometryMember6(new TerrainsGetResponse_geoJsonMember8_geometryMember6());
        $result->setTerrainsGetResponseGeoJsonMember8GeometryMember7(new TerrainsGetResponse_geoJsonMember8_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsGetResponseGeoJsonMember8GeometryMember1() !== null || $this->getTerrainsGetResponseGeoJsonMember8GeometryMember2() !== null || $this->getTerrainsGetResponseGeoJsonMember8GeometryMember3() !== null || $this->getTerrainsGetResponseGeoJsonMember8GeometryMember4() !== null || $this->getTerrainsGetResponseGeoJsonMember8GeometryMember5() !== null || $this->getTerrainsGetResponseGeoJsonMember8GeometryMember6() !== null || $this->getTerrainsGetResponseGeoJsonMember8GeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsGetResponseGeoJsonMember8GeometryMember1(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember2(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember3(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember4(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember5(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember6(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember7());
        }
        return [];
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember8_geometryMember1 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember1
     * @return TerrainsGetResponse_geoJsonMember8_geometryMember1|null
    */
    public function getTerrainsGetResponseGeoJsonMember8GeometryMember1(): ?TerrainsGetResponse_geoJsonMember8_geometryMember1 {
        return $this->terrainsGetResponse_geoJsonMember8_geometryMember1;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember8_geometryMember2 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember2
     * @return TerrainsGetResponse_geoJsonMember8_geometryMember2|null
    */
    public function getTerrainsGetResponseGeoJsonMember8GeometryMember2(): ?TerrainsGetResponse_geoJsonMember8_geometryMember2 {
        return $this->terrainsGetResponse_geoJsonMember8_geometryMember2;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember8_geometryMember3 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember3
     * @return TerrainsGetResponse_geoJsonMember8_geometryMember3|null
    */
    public function getTerrainsGetResponseGeoJsonMember8GeometryMember3(): ?TerrainsGetResponse_geoJsonMember8_geometryMember3 {
        return $this->terrainsGetResponse_geoJsonMember8_geometryMember3;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember8_geometryMember4 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember4
     * @return TerrainsGetResponse_geoJsonMember8_geometryMember4|null
    */
    public function getTerrainsGetResponseGeoJsonMember8GeometryMember4(): ?TerrainsGetResponse_geoJsonMember8_geometryMember4 {
        return $this->terrainsGetResponse_geoJsonMember8_geometryMember4;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember8_geometryMember5 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember5
     * @return TerrainsGetResponse_geoJsonMember8_geometryMember5|null
    */
    public function getTerrainsGetResponseGeoJsonMember8GeometryMember5(): ?TerrainsGetResponse_geoJsonMember8_geometryMember5 {
        return $this->terrainsGetResponse_geoJsonMember8_geometryMember5;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember8_geometryMember6 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember6
     * @return TerrainsGetResponse_geoJsonMember8_geometryMember6|null
    */
    public function getTerrainsGetResponseGeoJsonMember8GeometryMember6(): ?TerrainsGetResponse_geoJsonMember8_geometryMember6 {
        return $this->terrainsGetResponse_geoJsonMember8_geometryMember6;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember8_geometryMember7 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember7
     * @return TerrainsGetResponse_geoJsonMember8_geometryMember7|null
    */
    public function getTerrainsGetResponseGeoJsonMember8GeometryMember7(): ?TerrainsGetResponse_geoJsonMember8_geometryMember7 {
        return $this->terrainsGetResponse_geoJsonMember8_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsGetResponseGeoJsonMember8GeometryMember1(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember2(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember3(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember4(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember5(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember6(), $this->getTerrainsGetResponseGeoJsonMember8GeometryMember7());
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember8_geometryMember1 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember1
     * @param TerrainsGetResponse_geoJsonMember8_geometryMember1|null $value Value to set for the TerrainsGetResponse_geoJsonMember8_geometryMember1 property.
    */
    public function setTerrainsGetResponseGeoJsonMember8GeometryMember1(?TerrainsGetResponse_geoJsonMember8_geometryMember1 $value): void {
        $this->terrainsGetResponse_geoJsonMember8_geometryMember1 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember8_geometryMember2 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember2
     * @param TerrainsGetResponse_geoJsonMember8_geometryMember2|null $value Value to set for the TerrainsGetResponse_geoJsonMember8_geometryMember2 property.
    */
    public function setTerrainsGetResponseGeoJsonMember8GeometryMember2(?TerrainsGetResponse_geoJsonMember8_geometryMember2 $value): void {
        $this->terrainsGetResponse_geoJsonMember8_geometryMember2 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember8_geometryMember3 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember3
     * @param TerrainsGetResponse_geoJsonMember8_geometryMember3|null $value Value to set for the TerrainsGetResponse_geoJsonMember8_geometryMember3 property.
    */
    public function setTerrainsGetResponseGeoJsonMember8GeometryMember3(?TerrainsGetResponse_geoJsonMember8_geometryMember3 $value): void {
        $this->terrainsGetResponse_geoJsonMember8_geometryMember3 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember8_geometryMember4 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember4
     * @param TerrainsGetResponse_geoJsonMember8_geometryMember4|null $value Value to set for the TerrainsGetResponse_geoJsonMember8_geometryMember4 property.
    */
    public function setTerrainsGetResponseGeoJsonMember8GeometryMember4(?TerrainsGetResponse_geoJsonMember8_geometryMember4 $value): void {
        $this->terrainsGetResponse_geoJsonMember8_geometryMember4 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember8_geometryMember5 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember5
     * @param TerrainsGetResponse_geoJsonMember8_geometryMember5|null $value Value to set for the TerrainsGetResponse_geoJsonMember8_geometryMember5 property.
    */
    public function setTerrainsGetResponseGeoJsonMember8GeometryMember5(?TerrainsGetResponse_geoJsonMember8_geometryMember5 $value): void {
        $this->terrainsGetResponse_geoJsonMember8_geometryMember5 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember8_geometryMember6 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember6
     * @param TerrainsGetResponse_geoJsonMember8_geometryMember6|null $value Value to set for the TerrainsGetResponse_geoJsonMember8_geometryMember6 property.
    */
    public function setTerrainsGetResponseGeoJsonMember8GeometryMember6(?TerrainsGetResponse_geoJsonMember8_geometryMember6 $value): void {
        $this->terrainsGetResponse_geoJsonMember8_geometryMember6 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember8_geometryMember7 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8_geometryMember7
     * @param TerrainsGetResponse_geoJsonMember8_geometryMember7|null $value Value to set for the TerrainsGetResponse_geoJsonMember8_geometryMember7 property.
    */
    public function setTerrainsGetResponseGeoJsonMember8GeometryMember7(?TerrainsGetResponse_geoJsonMember8_geometryMember7 $value): void {
        $this->terrainsGetResponse_geoJsonMember8_geometryMember7 = $value;
    }

}
