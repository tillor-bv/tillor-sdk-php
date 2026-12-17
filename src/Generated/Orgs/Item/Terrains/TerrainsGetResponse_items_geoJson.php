<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsGetResponse_items_geoJsonMember1, TerrainsGetResponse_items_geoJsonMember2, TerrainsGetResponse_items_geoJsonMember3, TerrainsGetResponse_items_geoJsonMember4, TerrainsGetResponse_items_geoJsonMember5, TerrainsGetResponse_items_geoJsonMember6, TerrainsGetResponse_items_geoJsonMember7, TerrainsGetResponse_items_geoJsonMember8, TerrainsGetResponse_items_geoJsonMember9
*/
class TerrainsGetResponse_items_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsGetResponse_items_geoJsonMember1|null $terrainsGetResponse_items_geoJsonMember1 Composed type representation for type TerrainsGetResponse_items_geoJsonMember1
    */
    private ?TerrainsGetResponse_items_geoJsonMember1 $terrainsGetResponse_items_geoJsonMember1 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember2|null $terrainsGetResponse_items_geoJsonMember2 Composed type representation for type TerrainsGetResponse_items_geoJsonMember2
    */
    private ?TerrainsGetResponse_items_geoJsonMember2 $terrainsGetResponse_items_geoJsonMember2 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember3|null $terrainsGetResponse_items_geoJsonMember3 Composed type representation for type TerrainsGetResponse_items_geoJsonMember3
    */
    private ?TerrainsGetResponse_items_geoJsonMember3 $terrainsGetResponse_items_geoJsonMember3 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember4|null $terrainsGetResponse_items_geoJsonMember4 Composed type representation for type TerrainsGetResponse_items_geoJsonMember4
    */
    private ?TerrainsGetResponse_items_geoJsonMember4 $terrainsGetResponse_items_geoJsonMember4 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember5|null $terrainsGetResponse_items_geoJsonMember5 Composed type representation for type TerrainsGetResponse_items_geoJsonMember5
    */
    private ?TerrainsGetResponse_items_geoJsonMember5 $terrainsGetResponse_items_geoJsonMember5 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember6|null $terrainsGetResponse_items_geoJsonMember6 Composed type representation for type TerrainsGetResponse_items_geoJsonMember6
    */
    private ?TerrainsGetResponse_items_geoJsonMember6 $terrainsGetResponse_items_geoJsonMember6 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember7|null $terrainsGetResponse_items_geoJsonMember7 Composed type representation for type TerrainsGetResponse_items_geoJsonMember7
    */
    private ?TerrainsGetResponse_items_geoJsonMember7 $terrainsGetResponse_items_geoJsonMember7 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember8|null $terrainsGetResponse_items_geoJsonMember8 Composed type representation for type TerrainsGetResponse_items_geoJsonMember8
    */
    private ?TerrainsGetResponse_items_geoJsonMember8 $terrainsGetResponse_items_geoJsonMember8 = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJsonMember9|null $terrainsGetResponse_items_geoJsonMember9 Composed type representation for type TerrainsGetResponse_items_geoJsonMember9
    */
    private ?TerrainsGetResponse_items_geoJsonMember9 $terrainsGetResponse_items_geoJsonMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsGetResponse_items_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsGetResponse_items_geoJson {
        $result = new TerrainsGetResponse_items_geoJson();
        $result->setTerrainsGetResponseItemsGeoJsonMember1(new TerrainsGetResponse_items_geoJsonMember1());
        $result->setTerrainsGetResponseItemsGeoJsonMember2(new TerrainsGetResponse_items_geoJsonMember2());
        $result->setTerrainsGetResponseItemsGeoJsonMember3(new TerrainsGetResponse_items_geoJsonMember3());
        $result->setTerrainsGetResponseItemsGeoJsonMember4(new TerrainsGetResponse_items_geoJsonMember4());
        $result->setTerrainsGetResponseItemsGeoJsonMember5(new TerrainsGetResponse_items_geoJsonMember5());
        $result->setTerrainsGetResponseItemsGeoJsonMember6(new TerrainsGetResponse_items_geoJsonMember6());
        $result->setTerrainsGetResponseItemsGeoJsonMember7(new TerrainsGetResponse_items_geoJsonMember7());
        $result->setTerrainsGetResponseItemsGeoJsonMember8(new TerrainsGetResponse_items_geoJsonMember8());
        $result->setTerrainsGetResponseItemsGeoJsonMember9(new TerrainsGetResponse_items_geoJsonMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsGetResponseItemsGeoJsonMember1() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember2() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember3() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember4() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember5() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember6() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember7() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember8() !== null || $this->getTerrainsGetResponseItemsGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsGetResponseItemsGeoJsonMember1(), $this->getTerrainsGetResponseItemsGeoJsonMember2(), $this->getTerrainsGetResponseItemsGeoJsonMember3(), $this->getTerrainsGetResponseItemsGeoJsonMember4(), $this->getTerrainsGetResponseItemsGeoJsonMember5(), $this->getTerrainsGetResponseItemsGeoJsonMember6(), $this->getTerrainsGetResponseItemsGeoJsonMember7(), $this->getTerrainsGetResponseItemsGeoJsonMember8(), $this->getTerrainsGetResponseItemsGeoJsonMember9());
        }
        return [];
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember1 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember1
     * @return TerrainsGetResponse_items_geoJsonMember1|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember1(): ?TerrainsGetResponse_items_geoJsonMember1 {
        return $this->terrainsGetResponse_items_geoJsonMember1;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember2 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember2
     * @return TerrainsGetResponse_items_geoJsonMember2|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember2(): ?TerrainsGetResponse_items_geoJsonMember2 {
        return $this->terrainsGetResponse_items_geoJsonMember2;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember3 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember3
     * @return TerrainsGetResponse_items_geoJsonMember3|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember3(): ?TerrainsGetResponse_items_geoJsonMember3 {
        return $this->terrainsGetResponse_items_geoJsonMember3;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember4 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember4
     * @return TerrainsGetResponse_items_geoJsonMember4|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember4(): ?TerrainsGetResponse_items_geoJsonMember4 {
        return $this->terrainsGetResponse_items_geoJsonMember4;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember5 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember5
     * @return TerrainsGetResponse_items_geoJsonMember5|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember5(): ?TerrainsGetResponse_items_geoJsonMember5 {
        return $this->terrainsGetResponse_items_geoJsonMember5;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember6 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember6
     * @return TerrainsGetResponse_items_geoJsonMember6|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember6(): ?TerrainsGetResponse_items_geoJsonMember6 {
        return $this->terrainsGetResponse_items_geoJsonMember6;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember7 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember7
     * @return TerrainsGetResponse_items_geoJsonMember7|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember7(): ?TerrainsGetResponse_items_geoJsonMember7 {
        return $this->terrainsGetResponse_items_geoJsonMember7;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember8 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember8
     * @return TerrainsGetResponse_items_geoJsonMember8|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember8(): ?TerrainsGetResponse_items_geoJsonMember8 {
        return $this->terrainsGetResponse_items_geoJsonMember8;
    }

    /**
     * Gets the terrainsGetResponse_items_geoJsonMember9 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9
     * @return TerrainsGetResponse_items_geoJsonMember9|null
    */
    public function getTerrainsGetResponseItemsGeoJsonMember9(): ?TerrainsGetResponse_items_geoJsonMember9 {
        return $this->terrainsGetResponse_items_geoJsonMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsGetResponseItemsGeoJsonMember1(), $this->getTerrainsGetResponseItemsGeoJsonMember2(), $this->getTerrainsGetResponseItemsGeoJsonMember3(), $this->getTerrainsGetResponseItemsGeoJsonMember4(), $this->getTerrainsGetResponseItemsGeoJsonMember5(), $this->getTerrainsGetResponseItemsGeoJsonMember6(), $this->getTerrainsGetResponseItemsGeoJsonMember7(), $this->getTerrainsGetResponseItemsGeoJsonMember8(), $this->getTerrainsGetResponseItemsGeoJsonMember9());
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember1 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember1
     * @param TerrainsGetResponse_items_geoJsonMember1|null $value Value to set for the terrainsGetResponse_items_geoJsonMember1 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember1(?TerrainsGetResponse_items_geoJsonMember1 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember1 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember2 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember2
     * @param TerrainsGetResponse_items_geoJsonMember2|null $value Value to set for the terrainsGetResponse_items_geoJsonMember2 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember2(?TerrainsGetResponse_items_geoJsonMember2 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember2 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember3 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember3
     * @param TerrainsGetResponse_items_geoJsonMember3|null $value Value to set for the terrainsGetResponse_items_geoJsonMember3 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember3(?TerrainsGetResponse_items_geoJsonMember3 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember3 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember4 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember4
     * @param TerrainsGetResponse_items_geoJsonMember4|null $value Value to set for the terrainsGetResponse_items_geoJsonMember4 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember4(?TerrainsGetResponse_items_geoJsonMember4 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember4 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember5 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember5
     * @param TerrainsGetResponse_items_geoJsonMember5|null $value Value to set for the terrainsGetResponse_items_geoJsonMember5 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember5(?TerrainsGetResponse_items_geoJsonMember5 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember5 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember6 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember6
     * @param TerrainsGetResponse_items_geoJsonMember6|null $value Value to set for the terrainsGetResponse_items_geoJsonMember6 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember6(?TerrainsGetResponse_items_geoJsonMember6 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember6 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember7 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember7
     * @param TerrainsGetResponse_items_geoJsonMember7|null $value Value to set for the terrainsGetResponse_items_geoJsonMember7 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember7(?TerrainsGetResponse_items_geoJsonMember7 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember7 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember8 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember8
     * @param TerrainsGetResponse_items_geoJsonMember8|null $value Value to set for the terrainsGetResponse_items_geoJsonMember8 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember8(?TerrainsGetResponse_items_geoJsonMember8 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember8 = $value;
    }

    /**
     * Sets the terrainsGetResponse_items_geoJsonMember9 property value. Composed type representation for type TerrainsGetResponse_items_geoJsonMember9
     * @param TerrainsGetResponse_items_geoJsonMember9|null $value Value to set for the terrainsGetResponse_items_geoJsonMember9 property.
    */
    public function setTerrainsGetResponseItemsGeoJsonMember9(?TerrainsGetResponse_items_geoJsonMember9 $value): void {
        $this->terrainsGetResponse_items_geoJsonMember9 = $value;
    }

}
