<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MetersGetResponse_items_terrain_geoJsonMember1, MetersGetResponse_items_terrain_geoJsonMember2, MetersGetResponse_items_terrain_geoJsonMember3, MetersGetResponse_items_terrain_geoJsonMember4
*/
class MetersGetResponse_items_terrain_geoJson implements ComposedTypeWrapper, Parsable 
{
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
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMetersGetResponseItemsTerrainGeoJsonMember1() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember2() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember3() !== null || $this->getMetersGetResponseItemsTerrainGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMetersGetResponseItemsTerrainGeoJsonMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember4());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMetersGetResponseItemsTerrainGeoJsonMember1(), $this->getMetersGetResponseItemsTerrainGeoJsonMember2(), $this->getMetersGetResponseItemsTerrainGeoJsonMember3(), $this->getMetersGetResponseItemsTerrainGeoJsonMember4());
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

}
