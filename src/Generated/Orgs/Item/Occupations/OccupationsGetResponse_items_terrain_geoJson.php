<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_items_terrain_geoJsonMember1, OccupationsGetResponse_items_terrain_geoJsonMember2, OccupationsGetResponse_items_terrain_geoJsonMember3, OccupationsGetResponse_items_terrain_geoJsonMember4
*/
class OccupationsGetResponse_items_terrain_geoJson implements ComposedTypeWrapper, Parsable 
{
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
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseItemsTerrainGeoJsonMember1() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember2() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember3() !== null || $this->getOccupationsGetResponseItemsTerrainGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseItemsTerrainGeoJsonMember1(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember2(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember3(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember4());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseItemsTerrainGeoJsonMember1(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember2(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember3(), $this->getOccupationsGetResponseItemsTerrainGeoJsonMember4());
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

}
