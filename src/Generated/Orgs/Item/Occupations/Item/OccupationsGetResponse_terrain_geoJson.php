<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_terrain_geoJsonMember1, OccupationsGetResponse_terrain_geoJsonMember2, OccupationsGetResponse_terrain_geoJsonMember3, OccupationsGetResponse_terrain_geoJsonMember4, OccupationsGetResponse_terrain_geoJsonMember5, OccupationsGetResponse_terrain_geoJsonMember6, OccupationsGetResponse_terrain_geoJsonMember7, OccupationsGetResponse_terrain_geoJsonMember8, OccupationsGetResponse_terrain_geoJsonMember9
*/
class OccupationsGetResponse_terrain_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember1|null $occupationsGetResponse_terrain_geoJsonMember1 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember1
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember1 $occupationsGetResponse_terrain_geoJsonMember1 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember2|null $occupationsGetResponse_terrain_geoJsonMember2 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember2
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember2 $occupationsGetResponse_terrain_geoJsonMember2 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember3|null $occupationsGetResponse_terrain_geoJsonMember3 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember3
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember3 $occupationsGetResponse_terrain_geoJsonMember3 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember4|null $occupationsGetResponse_terrain_geoJsonMember4 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember4
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember4 $occupationsGetResponse_terrain_geoJsonMember4 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember5|null $occupationsGetResponse_terrain_geoJsonMember5 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember5
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember5 $occupationsGetResponse_terrain_geoJsonMember5 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember6|null $occupationsGetResponse_terrain_geoJsonMember6 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember6
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember6 $occupationsGetResponse_terrain_geoJsonMember6 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember7|null $occupationsGetResponse_terrain_geoJsonMember7 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember7
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember7 $occupationsGetResponse_terrain_geoJsonMember7 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember8|null $occupationsGetResponse_terrain_geoJsonMember8 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember8 $occupationsGetResponse_terrain_geoJsonMember8 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember9|null $occupationsGetResponse_terrain_geoJsonMember9 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember9
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember9 $occupationsGetResponse_terrain_geoJsonMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_terrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_terrain_geoJson {
        $result = new OccupationsGetResponse_terrain_geoJson();
        $result->setOccupationsGetResponseTerrainGeoJsonMember1(new OccupationsGetResponse_terrain_geoJsonMember1());
        $result->setOccupationsGetResponseTerrainGeoJsonMember2(new OccupationsGetResponse_terrain_geoJsonMember2());
        $result->setOccupationsGetResponseTerrainGeoJsonMember3(new OccupationsGetResponse_terrain_geoJsonMember3());
        $result->setOccupationsGetResponseTerrainGeoJsonMember4(new OccupationsGetResponse_terrain_geoJsonMember4());
        $result->setOccupationsGetResponseTerrainGeoJsonMember5(new OccupationsGetResponse_terrain_geoJsonMember5());
        $result->setOccupationsGetResponseTerrainGeoJsonMember6(new OccupationsGetResponse_terrain_geoJsonMember6());
        $result->setOccupationsGetResponseTerrainGeoJsonMember7(new OccupationsGetResponse_terrain_geoJsonMember7());
        $result->setOccupationsGetResponseTerrainGeoJsonMember8(new OccupationsGetResponse_terrain_geoJsonMember8());
        $result->setOccupationsGetResponseTerrainGeoJsonMember9(new OccupationsGetResponse_terrain_geoJsonMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseTerrainGeoJsonMember1() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember2() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember3() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember4() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember5() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember6() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember7() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember8() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseTerrainGeoJsonMember1(), $this->getOccupationsGetResponseTerrainGeoJsonMember2(), $this->getOccupationsGetResponseTerrainGeoJsonMember3(), $this->getOccupationsGetResponseTerrainGeoJsonMember4(), $this->getOccupationsGetResponseTerrainGeoJsonMember5(), $this->getOccupationsGetResponseTerrainGeoJsonMember6(), $this->getOccupationsGetResponseTerrainGeoJsonMember7(), $this->getOccupationsGetResponseTerrainGeoJsonMember8(), $this->getOccupationsGetResponseTerrainGeoJsonMember9());
        }
        return [];
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember1 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember1
     * @return OccupationsGetResponse_terrain_geoJsonMember1|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember1(): ?OccupationsGetResponse_terrain_geoJsonMember1 {
        return $this->occupationsGetResponse_terrain_geoJsonMember1;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember2 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember2
     * @return OccupationsGetResponse_terrain_geoJsonMember2|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember2(): ?OccupationsGetResponse_terrain_geoJsonMember2 {
        return $this->occupationsGetResponse_terrain_geoJsonMember2;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember3 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember3
     * @return OccupationsGetResponse_terrain_geoJsonMember3|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember3(): ?OccupationsGetResponse_terrain_geoJsonMember3 {
        return $this->occupationsGetResponse_terrain_geoJsonMember3;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember4 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember4
     * @return OccupationsGetResponse_terrain_geoJsonMember4|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember4(): ?OccupationsGetResponse_terrain_geoJsonMember4 {
        return $this->occupationsGetResponse_terrain_geoJsonMember4;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember5 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember5
     * @return OccupationsGetResponse_terrain_geoJsonMember5|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember5(): ?OccupationsGetResponse_terrain_geoJsonMember5 {
        return $this->occupationsGetResponse_terrain_geoJsonMember5;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember6 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember6
     * @return OccupationsGetResponse_terrain_geoJsonMember6|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember6(): ?OccupationsGetResponse_terrain_geoJsonMember6 {
        return $this->occupationsGetResponse_terrain_geoJsonMember6;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember7 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember7
     * @return OccupationsGetResponse_terrain_geoJsonMember7|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember7(): ?OccupationsGetResponse_terrain_geoJsonMember7 {
        return $this->occupationsGetResponse_terrain_geoJsonMember7;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember8 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8
     * @return OccupationsGetResponse_terrain_geoJsonMember8|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember8(): ?OccupationsGetResponse_terrain_geoJsonMember8 {
        return $this->occupationsGetResponse_terrain_geoJsonMember8;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember9 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember9
     * @return OccupationsGetResponse_terrain_geoJsonMember9|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember9(): ?OccupationsGetResponse_terrain_geoJsonMember9 {
        return $this->occupationsGetResponse_terrain_geoJsonMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseTerrainGeoJsonMember1(), $this->getOccupationsGetResponseTerrainGeoJsonMember2(), $this->getOccupationsGetResponseTerrainGeoJsonMember3(), $this->getOccupationsGetResponseTerrainGeoJsonMember4(), $this->getOccupationsGetResponseTerrainGeoJsonMember5(), $this->getOccupationsGetResponseTerrainGeoJsonMember6(), $this->getOccupationsGetResponseTerrainGeoJsonMember7(), $this->getOccupationsGetResponseTerrainGeoJsonMember8(), $this->getOccupationsGetResponseTerrainGeoJsonMember9());
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember1 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember1
     * @param OccupationsGetResponse_terrain_geoJsonMember1|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember1 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember1(?OccupationsGetResponse_terrain_geoJsonMember1 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember2 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember2
     * @param OccupationsGetResponse_terrain_geoJsonMember2|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember2 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember2(?OccupationsGetResponse_terrain_geoJsonMember2 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember3 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember3
     * @param OccupationsGetResponse_terrain_geoJsonMember3|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember3 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember3(?OccupationsGetResponse_terrain_geoJsonMember3 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember4 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember4
     * @param OccupationsGetResponse_terrain_geoJsonMember4|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember4 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember4(?OccupationsGetResponse_terrain_geoJsonMember4 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember4 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember5 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember5
     * @param OccupationsGetResponse_terrain_geoJsonMember5|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember5 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember5(?OccupationsGetResponse_terrain_geoJsonMember5 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember5 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember6 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember6
     * @param OccupationsGetResponse_terrain_geoJsonMember6|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember6 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember6(?OccupationsGetResponse_terrain_geoJsonMember6 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember6 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember7 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember7
     * @param OccupationsGetResponse_terrain_geoJsonMember7|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember7 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember7(?OccupationsGetResponse_terrain_geoJsonMember7 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember7 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember8 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8
     * @param OccupationsGetResponse_terrain_geoJsonMember8|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember8 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember8(?OccupationsGetResponse_terrain_geoJsonMember8 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember8 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember9 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember9
     * @param OccupationsGetResponse_terrain_geoJsonMember9|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember9 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember9(?OccupationsGetResponse_terrain_geoJsonMember9 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember9 = $value;
    }

}
