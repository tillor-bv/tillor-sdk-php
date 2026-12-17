<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1, MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2, MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3, MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4, MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5, MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6, MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7
*/
class MetersGetResponse_items_terrain_geoJsonMember8_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1|null $metersGetResponse_items_terrain_geoJsonMember8_geometryMember1 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1 $metersGetResponse_items_terrain_geoJsonMember8_geometryMember1 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2|null $metersGetResponse_items_terrain_geoJsonMember8_geometryMember2 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2 $metersGetResponse_items_terrain_geoJsonMember8_geometryMember2 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3|null $metersGetResponse_items_terrain_geoJsonMember8_geometryMember3 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3 $metersGetResponse_items_terrain_geoJsonMember8_geometryMember3 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4|null $metersGetResponse_items_terrain_geoJsonMember8_geometryMember4 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4 $metersGetResponse_items_terrain_geoJsonMember8_geometryMember4 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5|null $metersGetResponse_items_terrain_geoJsonMember8_geometryMember5 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5 $metersGetResponse_items_terrain_geoJsonMember8_geometryMember5 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6|null $metersGetResponse_items_terrain_geoJsonMember8_geometryMember6 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6 $metersGetResponse_items_terrain_geoJsonMember8_geometryMember6 = null;
    
    /**
     * @var MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7|null $metersGetResponse_items_terrain_geoJsonMember8_geometryMember7 Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7
    */
    private ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7 $metersGetResponse_items_terrain_geoJsonMember8_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersGetResponse_items_terrain_geoJsonMember8_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersGetResponse_items_terrain_geoJsonMember8_geometry {
        $result = new MetersGetResponse_items_terrain_geoJsonMember8_geometry();
        $result->setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember1(new MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember2(new MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember3(new MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember4(new MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember5(new MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember6(new MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6());
        $result->setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember7(new MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember1() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember2() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember3() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember4() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember5() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember6() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember4(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember5(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember6(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember7());
        }
        return [];
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1
     * @return MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember1(): ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1 {
        return $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember1;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2
     * @return MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember2(): ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2 {
        return $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember2;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3
     * @return MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember3(): ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3 {
        return $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember3;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4
     * @return MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember4(): ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4 {
        return $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember4;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5
     * @return MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember5(): ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5 {
        return $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember5;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6
     * @return MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember6(): ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6 {
        return $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember6;
    }

    /**
     * Gets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7
     * @return MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7|null
    */
    public function getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember7(): ?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7 {
        return $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember4(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember5(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember6(), $this->getMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember7());
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1
     * @param MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember8_geometryMember1 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember1(?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember1 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember1 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2
     * @param MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember8_geometryMember2 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember2(?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember2 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember2 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3
     * @param MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember8_geometryMember3 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember3(?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember3 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember3 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4
     * @param MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember8_geometryMember4 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember4(?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember4 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember4 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5
     * @param MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember8_geometryMember5 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember5(?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember5 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember5 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6
     * @param MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember8_geometryMember6 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember6(?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember6 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember6 = $value;
    }

    /**
     * Sets the metersGetResponse_items_terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7
     * @param MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7|null $value Value to set for the metersGetResponse_items_terrain_geoJsonMember8_geometryMember7 property.
    */
    public function setMetersGetResponseItemsTerrainGeoJsonMember8GeometryMember7(?MetersGetResponse_items_terrain_geoJsonMember8_geometryMember7 $value): void {
        $this->metersGetResponse_items_terrain_geoJsonMember8_geometryMember7 = $value;
    }

}
