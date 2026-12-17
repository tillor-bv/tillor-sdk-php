<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsGetResponse_geoJsonMember1, TerrainsGetResponse_geoJsonMember2, TerrainsGetResponse_geoJsonMember3, TerrainsGetResponse_geoJsonMember4, TerrainsGetResponse_geoJsonMember5, TerrainsGetResponse_geoJsonMember6, TerrainsGetResponse_geoJsonMember7, TerrainsGetResponse_geoJsonMember8, TerrainsGetResponse_geoJsonMember9
*/
class TerrainsGetResponse_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsGetResponse_geoJsonMember1|null $terrainsGetResponse_geoJsonMember1 Composed type representation for type TerrainsGetResponse_geoJsonMember1
    */
    private ?TerrainsGetResponse_geoJsonMember1 $terrainsGetResponse_geoJsonMember1 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember2|null $terrainsGetResponse_geoJsonMember2 Composed type representation for type TerrainsGetResponse_geoJsonMember2
    */
    private ?TerrainsGetResponse_geoJsonMember2 $terrainsGetResponse_geoJsonMember2 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember3|null $terrainsGetResponse_geoJsonMember3 Composed type representation for type TerrainsGetResponse_geoJsonMember3
    */
    private ?TerrainsGetResponse_geoJsonMember3 $terrainsGetResponse_geoJsonMember3 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember4|null $terrainsGetResponse_geoJsonMember4 Composed type representation for type TerrainsGetResponse_geoJsonMember4
    */
    private ?TerrainsGetResponse_geoJsonMember4 $terrainsGetResponse_geoJsonMember4 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember5|null $terrainsGetResponse_geoJsonMember5 Composed type representation for type TerrainsGetResponse_geoJsonMember5
    */
    private ?TerrainsGetResponse_geoJsonMember5 $terrainsGetResponse_geoJsonMember5 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember6|null $terrainsGetResponse_geoJsonMember6 Composed type representation for type TerrainsGetResponse_geoJsonMember6
    */
    private ?TerrainsGetResponse_geoJsonMember6 $terrainsGetResponse_geoJsonMember6 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember7|null $terrainsGetResponse_geoJsonMember7 Composed type representation for type TerrainsGetResponse_geoJsonMember7
    */
    private ?TerrainsGetResponse_geoJsonMember7 $terrainsGetResponse_geoJsonMember7 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember8|null $terrainsGetResponse_geoJsonMember8 Composed type representation for type TerrainsGetResponse_geoJsonMember8
    */
    private ?TerrainsGetResponse_geoJsonMember8 $terrainsGetResponse_geoJsonMember8 = null;
    
    /**
     * @var TerrainsGetResponse_geoJsonMember9|null $terrainsGetResponse_geoJsonMember9 Composed type representation for type TerrainsGetResponse_geoJsonMember9
    */
    private ?TerrainsGetResponse_geoJsonMember9 $terrainsGetResponse_geoJsonMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsGetResponse_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsGetResponse_geoJson {
        $result = new TerrainsGetResponse_geoJson();
        $result->setTerrainsGetResponseGeoJsonMember1(new TerrainsGetResponse_geoJsonMember1());
        $result->setTerrainsGetResponseGeoJsonMember2(new TerrainsGetResponse_geoJsonMember2());
        $result->setTerrainsGetResponseGeoJsonMember3(new TerrainsGetResponse_geoJsonMember3());
        $result->setTerrainsGetResponseGeoJsonMember4(new TerrainsGetResponse_geoJsonMember4());
        $result->setTerrainsGetResponseGeoJsonMember5(new TerrainsGetResponse_geoJsonMember5());
        $result->setTerrainsGetResponseGeoJsonMember6(new TerrainsGetResponse_geoJsonMember6());
        $result->setTerrainsGetResponseGeoJsonMember7(new TerrainsGetResponse_geoJsonMember7());
        $result->setTerrainsGetResponseGeoJsonMember8(new TerrainsGetResponse_geoJsonMember8());
        $result->setTerrainsGetResponseGeoJsonMember9(new TerrainsGetResponse_geoJsonMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsGetResponseGeoJsonMember1() !== null || $this->getTerrainsGetResponseGeoJsonMember2() !== null || $this->getTerrainsGetResponseGeoJsonMember3() !== null || $this->getTerrainsGetResponseGeoJsonMember4() !== null || $this->getTerrainsGetResponseGeoJsonMember5() !== null || $this->getTerrainsGetResponseGeoJsonMember6() !== null || $this->getTerrainsGetResponseGeoJsonMember7() !== null || $this->getTerrainsGetResponseGeoJsonMember8() !== null || $this->getTerrainsGetResponseGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsGetResponseGeoJsonMember1(), $this->getTerrainsGetResponseGeoJsonMember2(), $this->getTerrainsGetResponseGeoJsonMember3(), $this->getTerrainsGetResponseGeoJsonMember4(), $this->getTerrainsGetResponseGeoJsonMember5(), $this->getTerrainsGetResponseGeoJsonMember6(), $this->getTerrainsGetResponseGeoJsonMember7(), $this->getTerrainsGetResponseGeoJsonMember8(), $this->getTerrainsGetResponseGeoJsonMember9());
        }
        return [];
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember1 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1
     * @return TerrainsGetResponse_geoJsonMember1|null
    */
    public function getTerrainsGetResponseGeoJsonMember1(): ?TerrainsGetResponse_geoJsonMember1 {
        return $this->terrainsGetResponse_geoJsonMember1;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember2 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember2
     * @return TerrainsGetResponse_geoJsonMember2|null
    */
    public function getTerrainsGetResponseGeoJsonMember2(): ?TerrainsGetResponse_geoJsonMember2 {
        return $this->terrainsGetResponse_geoJsonMember2;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember3 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember3
     * @return TerrainsGetResponse_geoJsonMember3|null
    */
    public function getTerrainsGetResponseGeoJsonMember3(): ?TerrainsGetResponse_geoJsonMember3 {
        return $this->terrainsGetResponse_geoJsonMember3;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember4 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember4
     * @return TerrainsGetResponse_geoJsonMember4|null
    */
    public function getTerrainsGetResponseGeoJsonMember4(): ?TerrainsGetResponse_geoJsonMember4 {
        return $this->terrainsGetResponse_geoJsonMember4;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember5 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember5
     * @return TerrainsGetResponse_geoJsonMember5|null
    */
    public function getTerrainsGetResponseGeoJsonMember5(): ?TerrainsGetResponse_geoJsonMember5 {
        return $this->terrainsGetResponse_geoJsonMember5;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember6 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember6
     * @return TerrainsGetResponse_geoJsonMember6|null
    */
    public function getTerrainsGetResponseGeoJsonMember6(): ?TerrainsGetResponse_geoJsonMember6 {
        return $this->terrainsGetResponse_geoJsonMember6;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember7 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember7
     * @return TerrainsGetResponse_geoJsonMember7|null
    */
    public function getTerrainsGetResponseGeoJsonMember7(): ?TerrainsGetResponse_geoJsonMember7 {
        return $this->terrainsGetResponse_geoJsonMember7;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember8 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8
     * @return TerrainsGetResponse_geoJsonMember8|null
    */
    public function getTerrainsGetResponseGeoJsonMember8(): ?TerrainsGetResponse_geoJsonMember8 {
        return $this->terrainsGetResponse_geoJsonMember8;
    }

    /**
     * Gets the TerrainsGetResponse_geoJsonMember9 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember9
     * @return TerrainsGetResponse_geoJsonMember9|null
    */
    public function getTerrainsGetResponseGeoJsonMember9(): ?TerrainsGetResponse_geoJsonMember9 {
        return $this->terrainsGetResponse_geoJsonMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsGetResponseGeoJsonMember1(), $this->getTerrainsGetResponseGeoJsonMember2(), $this->getTerrainsGetResponseGeoJsonMember3(), $this->getTerrainsGetResponseGeoJsonMember4(), $this->getTerrainsGetResponseGeoJsonMember5(), $this->getTerrainsGetResponseGeoJsonMember6(), $this->getTerrainsGetResponseGeoJsonMember7(), $this->getTerrainsGetResponseGeoJsonMember8(), $this->getTerrainsGetResponseGeoJsonMember9());
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember1 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember1
     * @param TerrainsGetResponse_geoJsonMember1|null $value Value to set for the TerrainsGetResponse_geoJsonMember1 property.
    */
    public function setTerrainsGetResponseGeoJsonMember1(?TerrainsGetResponse_geoJsonMember1 $value): void {
        $this->terrainsGetResponse_geoJsonMember1 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember2 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember2
     * @param TerrainsGetResponse_geoJsonMember2|null $value Value to set for the TerrainsGetResponse_geoJsonMember2 property.
    */
    public function setTerrainsGetResponseGeoJsonMember2(?TerrainsGetResponse_geoJsonMember2 $value): void {
        $this->terrainsGetResponse_geoJsonMember2 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember3 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember3
     * @param TerrainsGetResponse_geoJsonMember3|null $value Value to set for the TerrainsGetResponse_geoJsonMember3 property.
    */
    public function setTerrainsGetResponseGeoJsonMember3(?TerrainsGetResponse_geoJsonMember3 $value): void {
        $this->terrainsGetResponse_geoJsonMember3 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember4 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember4
     * @param TerrainsGetResponse_geoJsonMember4|null $value Value to set for the TerrainsGetResponse_geoJsonMember4 property.
    */
    public function setTerrainsGetResponseGeoJsonMember4(?TerrainsGetResponse_geoJsonMember4 $value): void {
        $this->terrainsGetResponse_geoJsonMember4 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember5 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember5
     * @param TerrainsGetResponse_geoJsonMember5|null $value Value to set for the TerrainsGetResponse_geoJsonMember5 property.
    */
    public function setTerrainsGetResponseGeoJsonMember5(?TerrainsGetResponse_geoJsonMember5 $value): void {
        $this->terrainsGetResponse_geoJsonMember5 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember6 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember6
     * @param TerrainsGetResponse_geoJsonMember6|null $value Value to set for the TerrainsGetResponse_geoJsonMember6 property.
    */
    public function setTerrainsGetResponseGeoJsonMember6(?TerrainsGetResponse_geoJsonMember6 $value): void {
        $this->terrainsGetResponse_geoJsonMember6 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember7 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember7
     * @param TerrainsGetResponse_geoJsonMember7|null $value Value to set for the TerrainsGetResponse_geoJsonMember7 property.
    */
    public function setTerrainsGetResponseGeoJsonMember7(?TerrainsGetResponse_geoJsonMember7 $value): void {
        $this->terrainsGetResponse_geoJsonMember7 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember8 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember8
     * @param TerrainsGetResponse_geoJsonMember8|null $value Value to set for the TerrainsGetResponse_geoJsonMember8 property.
    */
    public function setTerrainsGetResponseGeoJsonMember8(?TerrainsGetResponse_geoJsonMember8 $value): void {
        $this->terrainsGetResponse_geoJsonMember8 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_geoJsonMember9 property value. Composed type representation for type TerrainsGetResponse_geoJsonMember9
     * @param TerrainsGetResponse_geoJsonMember9|null $value Value to set for the TerrainsGetResponse_geoJsonMember9 property.
    */
    public function setTerrainsGetResponseGeoJsonMember9(?TerrainsGetResponse_geoJsonMember9 $value): void {
        $this->terrainsGetResponse_geoJsonMember9 = $value;
    }

}
