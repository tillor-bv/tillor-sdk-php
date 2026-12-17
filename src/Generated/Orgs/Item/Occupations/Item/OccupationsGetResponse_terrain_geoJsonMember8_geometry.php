<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1, OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2, OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3, OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4, OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5, OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6, OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7
*/
class OccupationsGetResponse_terrain_geoJsonMember8_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1|null $occupationsGetResponse_terrain_geoJsonMember8_geometryMember1 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1 $occupationsGetResponse_terrain_geoJsonMember8_geometryMember1 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2|null $occupationsGetResponse_terrain_geoJsonMember8_geometryMember2 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2 $occupationsGetResponse_terrain_geoJsonMember8_geometryMember2 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3|null $occupationsGetResponse_terrain_geoJsonMember8_geometryMember3 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3 $occupationsGetResponse_terrain_geoJsonMember8_geometryMember3 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4|null $occupationsGetResponse_terrain_geoJsonMember8_geometryMember4 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4 $occupationsGetResponse_terrain_geoJsonMember8_geometryMember4 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5|null $occupationsGetResponse_terrain_geoJsonMember8_geometryMember5 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5 $occupationsGetResponse_terrain_geoJsonMember8_geometryMember5 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6|null $occupationsGetResponse_terrain_geoJsonMember8_geometryMember6 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6 $occupationsGetResponse_terrain_geoJsonMember8_geometryMember6 = null;
    
    /**
     * @var OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7|null $occupationsGetResponse_terrain_geoJsonMember8_geometryMember7 Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7
    */
    private ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7 $occupationsGetResponse_terrain_geoJsonMember8_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_terrain_geoJsonMember8_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_terrain_geoJsonMember8_geometry {
        $result = new OccupationsGetResponse_terrain_geoJsonMember8_geometry();
        $result->setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember1(new OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1());
        $result->setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember2(new OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2());
        $result->setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember3(new OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3());
        $result->setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember4(new OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4());
        $result->setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember5(new OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5());
        $result->setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember6(new OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6());
        $result->setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember7(new OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember1() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember2() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember3() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember4() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember5() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember6() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember1(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember2(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember3(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember4(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember5(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember6(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember7());
        }
        return [];
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1
     * @return OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember1(): ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1 {
        return $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember1;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2
     * @return OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember2(): ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2 {
        return $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember2;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3
     * @return OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember3(): ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3 {
        return $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember3;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4
     * @return OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember4(): ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4 {
        return $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember4;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5
     * @return OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember5(): ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5 {
        return $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember5;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6
     * @return OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember6(): ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6 {
        return $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember6;
    }

    /**
     * Gets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7
     * @return OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7|null
    */
    public function getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember7(): ?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7 {
        return $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember1(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember2(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember3(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember4(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember5(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember6(), $this->getOccupationsGetResponseTerrainGeoJsonMember8GeometryMember7());
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1
     * @param OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember1(?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember1 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember1 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2
     * @param OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember2(?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember2 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember2 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3
     * @param OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember3(?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember3 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember3 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4
     * @param OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember4(?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember4 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember4 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5
     * @param OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember5(?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember5 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember5 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6
     * @param OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember6(?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember6 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember6 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7
     * @param OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7|null $value Value to set for the OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7 property.
    */
    public function setOccupationsGetResponseTerrainGeoJsonMember8GeometryMember7(?OccupationsGetResponse_terrain_geoJsonMember8_geometryMember7 $value): void {
        $this->occupationsGetResponse_terrain_geoJsonMember8_geometryMember7 = $value;
    }

}
