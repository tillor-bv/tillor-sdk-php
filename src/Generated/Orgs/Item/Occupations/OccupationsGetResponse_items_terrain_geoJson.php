<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_items_terrain_geoJsonMember1, OccupationsGetResponse_items_terrain_geoJsonMember2, OccupationsGetResponse_items_terrain_geoJsonMember3, OccupationsGetResponse_items_terrain_geoJsonMember4, OccupationsGetResponse_items_terrain_geoJsonMember5, OccupationsGetResponse_items_terrain_geoJsonMember6, OccupationsGetResponse_items_terrain_geoJsonMember7, OccupationsGetResponse_items_terrain_geoJsonMember8, OccupationsGetResponse_items_terrain_geoJsonMember9
*/
class OccupationsGetResponse_items_terrain_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember1|null $occupationsGetResponse_items_terrain_geoJsonMember1 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember1
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember1 $occupationsGetResponse_items_terrain_geoJsonMember1 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember2|null $occupationsGetResponse_items_terrain_geoJsonMember2 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember2
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember2 $occupationsGetResponse_items_terrain_geoJsonMember2 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember3|null $occupationsGetResponse_items_terrain_geoJsonMember3 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember3
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember3 $occupationsGetResponse_items_terrain_geoJsonMember3 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember4|null $occupationsGetResponse_items_terrain_geoJsonMember4 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember4
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember4 $occupationsGetResponse_items_terrain_geoJsonMember4 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember5|null $occupationsGetResponse_items_terrain_geoJsonMember5 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember5
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember5 $occupationsGetResponse_items_terrain_geoJsonMember5 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember6|null $occupationsGetResponse_items_terrain_geoJsonMember6 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember6
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember6 $occupationsGetResponse_items_terrain_geoJsonMember6 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember7|null $occupationsGetResponse_items_terrain_geoJsonMember7 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember7
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember7 $occupationsGetResponse_items_terrain_geoJsonMember7 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember8|null $occupationsGetResponse_items_terrain_geoJsonMember8 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember8
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember8 $occupationsGetResponse_items_terrain_geoJsonMember8 = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain_geoJsonMember9|null $occupationsGetResponse_items_terrain_geoJsonMember9 Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9
    */
    private ?OccupationsGetResponse_items_terrain_geoJsonMember9 $occupationsGetResponse_items_terrain_geoJsonMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_items_terrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_items_terrain_geoJson {
        $result = new OccupationsGetResponse_items_terrain_geoJson();
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember1(new OccupationsGetResponse_items_terrain_geoJsonMember1());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember2(new OccupationsGetResponse_items_terrain_geoJsonMember2());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember3(new OccupationsGetResponse_items_terrain_geoJsonMember3());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember4(new OccupationsGetResponse_items_terrain_geoJsonMember4());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember5(new OccupationsGetResponse_items_terrain_geoJsonMember5());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember6(new OccupationsGetResponse_items_terrain_geoJsonMember6());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember7(new OccupationsGetResponse_items_terrain_geoJsonMember7());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember8(new OccupationsGetResponse_items_terrain_geoJsonMember8());
        $result->setOccupationsGetResponseItemsTerrainGeoJsonMember9(new OccupationsGetResponse_items_terrain_geoJsonMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseItemsTerrainGeoJsonMember1() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember2() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember3() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember4() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember5() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember6() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember7() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember8() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseItemsTerrainGeoJsonMember1(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember2(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember3(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember4(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember5(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember6(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember7(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember8(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9());
        }
        return [];
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember1 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember1
     * @return OccupationsGetResponse_items_terrain_geoJsonMember1|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember1(): ?OccupationsGetResponse_items_terrain_geoJsonMember1 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember1;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember2 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember2
     * @return OccupationsGetResponse_items_terrain_geoJsonMember2|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember2(): ?OccupationsGetResponse_items_terrain_geoJsonMember2 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember2;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember3 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember3
     * @return OccupationsGetResponse_items_terrain_geoJsonMember3|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember3(): ?OccupationsGetResponse_items_terrain_geoJsonMember3 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember3;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember4 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember4
     * @return OccupationsGetResponse_items_terrain_geoJsonMember4|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember4(): ?OccupationsGetResponse_items_terrain_geoJsonMember4 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember4;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember5 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember5
     * @return OccupationsGetResponse_items_terrain_geoJsonMember5|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember5(): ?OccupationsGetResponse_items_terrain_geoJsonMember5 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember5;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember6 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember6
     * @return OccupationsGetResponse_items_terrain_geoJsonMember6|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember6(): ?OccupationsGetResponse_items_terrain_geoJsonMember6 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember6;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember7 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember7
     * @return OccupationsGetResponse_items_terrain_geoJsonMember7|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember7(): ?OccupationsGetResponse_items_terrain_geoJsonMember7 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember7;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember8 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember8
     * @return OccupationsGetResponse_items_terrain_geoJsonMember8|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember8(): ?OccupationsGetResponse_items_terrain_geoJsonMember8 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember8;
    }

    /**
     * Gets the occupationsGetResponse_items_terrain_geoJsonMember9 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9
     * @return OccupationsGetResponse_items_terrain_geoJsonMember9|null
    */
    public function getOccupationsGetResponseItemsTerrainGeoJsonMember9(): ?OccupationsGetResponse_items_terrain_geoJsonMember9 {
        return $this->occupationsGetResponse_items_terrain_geoJsonMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseItemsTerrainGeoJsonMember1(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember2(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember3(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember4(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember5(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember6(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember7(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember8(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember9());
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember1 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember1
     * @param OccupationsGetResponse_items_terrain_geoJsonMember1|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember1 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember1(?OccupationsGetResponse_items_terrain_geoJsonMember1 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember2 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember2
     * @param OccupationsGetResponse_items_terrain_geoJsonMember2|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember2 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember2(?OccupationsGetResponse_items_terrain_geoJsonMember2 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember3 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember3
     * @param OccupationsGetResponse_items_terrain_geoJsonMember3|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember3 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember3(?OccupationsGetResponse_items_terrain_geoJsonMember3 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember4 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember4
     * @param OccupationsGetResponse_items_terrain_geoJsonMember4|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember4 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember4(?OccupationsGetResponse_items_terrain_geoJsonMember4 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember4 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember5 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember5
     * @param OccupationsGetResponse_items_terrain_geoJsonMember5|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember5 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember5(?OccupationsGetResponse_items_terrain_geoJsonMember5 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember5 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember6 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember6
     * @param OccupationsGetResponse_items_terrain_geoJsonMember6|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember6 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember6(?OccupationsGetResponse_items_terrain_geoJsonMember6 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember6 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember7 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember7
     * @param OccupationsGetResponse_items_terrain_geoJsonMember7|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember7 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember7(?OccupationsGetResponse_items_terrain_geoJsonMember7 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember7 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember8 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember8
     * @param OccupationsGetResponse_items_terrain_geoJsonMember8|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember8 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember8(?OccupationsGetResponse_items_terrain_geoJsonMember8 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember8 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_terrain_geoJsonMember9 property value. Composed type representation for type OccupationsGetResponse_items_terrain_geoJsonMember9
     * @param OccupationsGetResponse_items_terrain_geoJsonMember9|null $value Value to set for the occupationsGetResponse_items_terrain_geoJsonMember9 property.
    */
    public function setOccupationsGetResponseItemsTerrainGeoJsonMember9(?OccupationsGetResponse_items_terrain_geoJsonMember9 $value): void {
        $this->occupationsGetResponse_items_terrain_geoJsonMember9 = $value;
    }

}
