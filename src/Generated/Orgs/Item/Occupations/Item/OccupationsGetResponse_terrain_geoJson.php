<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_terrain_geoJsonMember1, OccupationsGetResponse_terrain_geoJsonMember2, OccupationsGetResponse_terrain_geoJsonMember3, OccupationsGetResponse_terrain_geoJsonMember4
*/
class OccupationsGetResponse_terrain_geoJson implements ComposedTypeWrapper, Parsable 
{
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
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseTerrainGeoJsonMember1() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember2() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember3() !== null || $this->getOccupationsGetResponseTerrainGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseTerrainGeoJsonMember1(), $this->getOccupationsGetResponseTerrainGeoJsonMember2(), $this->getOccupationsGetResponseTerrainGeoJsonMember3(), $this->getOccupationsGetResponseTerrainGeoJsonMember4());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseTerrainGeoJsonMember1(), $this->getOccupationsGetResponseTerrainGeoJsonMember2(), $this->getOccupationsGetResponseTerrainGeoJsonMember3(), $this->getOccupationsGetResponseTerrainGeoJsonMember4());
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

}
