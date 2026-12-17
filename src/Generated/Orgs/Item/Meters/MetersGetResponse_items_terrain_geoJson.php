<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MetersGetResponse_items_terrain_geoJsonMember1, MetersGetResponse_items_terrain_geoJsonMember2, MetersGetResponse_items_terrain_geoJsonMember3, MetersGetResponse_items_terrain_geoJsonMember4, MetersGetResponse_items_terrain_geoJsonMember5, MetersGetResponse_items_terrain_geoJsonMember6, MetersGetResponse_items_terrain_geoJsonMember7, MetersGetResponse_items_terrain_geoJsonMember8, MetersGetResponse_items_terrain_geoJsonMember9
*/
class MetersGetResponse_items_terrain_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember1|null $metersGetResponse_items_terrain_geoJsonMember1 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember1
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember1 $metersGetResponse_items_terrain_geoJsonMember1 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember2|null $metersGetResponse_items_terrain_geoJsonMember2 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember2
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember2 $metersGetResponse_items_terrain_geoJsonMember2 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember3|null $metersGetResponse_items_terrain_geoJsonMember3 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember3
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember3 $metersGetResponse_items_terrain_geoJsonMember3 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember4|null $metersGetResponse_items_terrain_geoJsonMember4 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember4
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember4 $metersGetResponse_items_terrain_geoJsonMember4 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember5|null $metersGetResponse_items_terrain_geoJsonMember5 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember5
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember5 $metersGetResponse_items_terrain_geoJsonMember5 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember6|null $metersGetResponse_items_terrain_geoJsonMember6 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember6
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember6 $metersGetResponse_items_terrain_geoJsonMember6 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember7|null $metersGetResponse_items_terrain_geoJsonMember7 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember7
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember7 $metersGetResponse_items_terrain_geoJsonMember7 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember8|null $metersGetResponse_items_terrain_geoJsonMember8 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember8 $metersGetResponse_items_terrain_geoJsonMember8 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember9|null $metersGetResponse_items_terrain_geoJsonMember9 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember9 $metersGetResponse_items_terrain_geoJsonMember9 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersGetResponse_items_terrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersGetResponse_items_terrain_geoJson {
        $result = new MetersGetResponse_items_terrain_geoJson();
        $result->setMetersGetResponseItemsTerrainGeoJsonMember1(new MetersGetResponse_items_terrain_geoJsonMember1());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember2(new MetersGetResponse_items_terrain_geoJsonMember2());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember3(new MetersGetResponse_items_terrain_geoJsonMember3());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember4(new MetersGetResponse_items_terrain_geoJsonMember4());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember5(new MetersGetResponse_items_terrain_geoJsonMember5());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember6(new MetersGetResponse_items_terrain_geoJsonMember6());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember7(new MetersGetResponse_items_terrain_geoJsonMember7());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember8(new MetersGetResponse_items_terrain_geoJsonMember8());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember9(new MetersGetResponse_items_terrain_geoJsonMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMetersGetResponseItemsTerrainGeoJsonMember1() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember2() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember3() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember4() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember5() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember6() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember7() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember8() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMetersGetResponseItemsTerrainGeoJsonMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember4(), $this->getMetersGetResponseItemsTerrainGeoJsonMember5(), $this->getMetersGetResponseItemsTerrainGeoJsonMember6(), $this->getMetersGetResponseItemsTerrainGeoJsonMember7(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9());
        }
        return [];
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember1 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember1
     * @return MetersGetResponse_items_terrain_geoJsonMember1|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember1(): ?MetersGetResponse_items_terrain_geoJsonMember1 {
        return $this->metersGetResponse_items_terrain_geoJsonMember1;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember2 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember2
     * @return MetersGetResponse_items_terrain_geoJsonMember2|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember2(): ?MetersGetResponse_items_terrain_geoJsonMember2 {
        return $this->metersGetResponse_items_terrain_geoJsonMember2;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember3 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember3
     * @return MetersGetResponse_items_terrain_geoJsonMember3|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember3(): ?MetersGetResponse_items_terrain_geoJsonMember3 {
        return $this->metersGetResponse_items_terrain_geoJsonMember3;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember4 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember4
     * @return MetersGetResponse_items_terrain_geoJsonMember4|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember4(): ?MetersGetResponse_items_terrain_geoJsonMember4 {
        return $this->metersGetResponse_items_terrain_geoJsonMember4;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember5 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember5
     * @return MetersGetResponse_items_terrain_geoJsonMember5|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember5(): ?MetersGetResponse_items_terrain_geoJsonMember5 {
        return $this->metersGetResponse_items_terrain_geoJsonMember5;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember6 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember6
     * @return MetersGetResponse_items_terrain_geoJsonMember6|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember6(): ?MetersGetResponse_items_terrain_geoJsonMember6 {
        return $this->metersGetResponse_items_terrain_geoJsonMember6;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember7 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember7
     * @return MetersGetResponse_items_terrain_geoJsonMember7|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember7(): ?MetersGetResponse_items_terrain_geoJsonMember7 {
        return $this->metersGetResponse_items_terrain_geoJsonMember7;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember8 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8
     * @return MetersGetResponse_items_terrain_geoJsonMember8|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember8(): ?MetersGetResponse_items_terrain_geoJsonMember8 {
        return $this->metersGetResponse_items_terrain_geoJsonMember8;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember9 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9
     * @return MetersGetResponse_items_terrain_geoJsonMember9|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember9(): ?MetersGetResponse_items_terrain_geoJsonMember9 {
        return $this->metersGetResponse_items_terrain_geoJsonMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMetersGetResponseItemsTerrainGeoJsonMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember4(), $this->getMetersGetResponseItemsTerrainGeoJsonMember5(), $this->getMetersGetResponseItemsTerrainGeoJsonMember6(), $this->getMetersGetResponseItemsTerrainGeoJsonMember7(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8(), $this->getMetersGetResponseItemsTerrainGeoJsonMember9());
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember1 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember1
     * @param MetersGetResponse_items_terrain_geoJsonMember1|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember1 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember1(?MetersGetResponse_items_terrain_geoJsonMember1 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember2 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember2
     * @param MetersGetResponse_items_terrain_geoJsonMember2|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember2 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember2(?MetersGetResponse_items_terrain_geoJsonMember2 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember3 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember3
     * @param MetersGetResponse_items_terrain_geoJsonMember3|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember3 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember3(?MetersGetResponse_items_terrain_geoJsonMember3 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember4 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember4
     * @param MetersGetResponse_items_terrain_geoJsonMember4|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember4 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember4(?MetersGetResponse_items_terrain_geoJsonMember4 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember4 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember5 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember5
     * @param MetersGetResponse_items_terrain_geoJsonMember5|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember5 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember5(?MetersGetResponse_items_terrain_geoJsonMember5 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember5 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember6 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember6
     * @param MetersGetResponse_items_terrain_geoJsonMember6|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember6 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember6(?MetersGetResponse_items_terrain_geoJsonMember6 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember6 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember7 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember7
     * @param MetersGetResponse_items_terrain_geoJsonMember7|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember7 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember7(?MetersGetResponse_items_terrain_geoJsonMember7 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember7 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember8 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8
     * @param MetersGetResponse_items_terrain_geoJsonMember8|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember8 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember8(?MetersGetResponse_items_terrain_geoJsonMember8 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember8 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember9 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember9
     * @param MetersGetResponse_items_terrain_geoJsonMember9|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember9 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember9(?MetersGetResponse_items_terrain_geoJsonMember9 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember9 = $value;
    }

}
