<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPutRequestBody_geoJsonMember1, TerrainsPutRequestBody_geoJsonMember2, TerrainsPutRequestBody_geoJsonMember3
*/
class TerrainsPutRequestBody_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPutRequestBody_geoJsonMember1|null $terrainsPutRequestBody_geoJsonMember1 Composed type representation for type TerrainsPutRequestBody_geoJsonMember1
    */
    private ?TerrainsPutRequestBody_geoJsonMember1 $terrainsPutRequestBody_geoJsonMember1 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember2|null $terrainsPutRequestBody_geoJsonMember2 Composed type representation for type TerrainsPutRequestBody_geoJsonMember2
    */
    private ?TerrainsPutRequestBody_geoJsonMember2 $terrainsPutRequestBody_geoJsonMember2 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember3|null $terrainsPutRequestBody_geoJsonMember3 Composed type representation for type TerrainsPutRequestBody_geoJsonMember3
    */
    private ?TerrainsPutRequestBody_geoJsonMember3 $terrainsPutRequestBody_geoJsonMember3 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPutRequestBody_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPutRequestBody_geoJson {
        $result = new TerrainsPutRequestBody_geoJson();
        $result->setTerrainsPutRequestBodyGeoJsonMember1(new TerrainsPutRequestBody_geoJsonMember1());
        $result->setTerrainsPutRequestBodyGeoJsonMember2(new TerrainsPutRequestBody_geoJsonMember2());
        $result->setTerrainsPutRequestBodyGeoJsonMember3(new TerrainsPutRequestBody_geoJsonMember3());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPutRequestBodyGeoJsonMember1() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember2() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember3() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPutRequestBodyGeoJsonMember1(), $this->getTerrainsPutRequestBodyGeoJsonMember2(), $this->getTerrainsPutRequestBodyGeoJsonMember3());
        }
        return [];
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember1 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1
     * @return TerrainsPutRequestBody_geoJsonMember1|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember1(): ?TerrainsPutRequestBody_geoJsonMember1 {
        return $this->terrainsPutRequestBody_geoJsonMember1;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember2 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2
     * @return TerrainsPutRequestBody_geoJsonMember2|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember2(): ?TerrainsPutRequestBody_geoJsonMember2 {
        return $this->terrainsPutRequestBody_geoJsonMember2;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember3 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3
     * @return TerrainsPutRequestBody_geoJsonMember3|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember3(): ?TerrainsPutRequestBody_geoJsonMember3 {
        return $this->terrainsPutRequestBody_geoJsonMember3;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPutRequestBodyGeoJsonMember1(), $this->getTerrainsPutRequestBodyGeoJsonMember2(), $this->getTerrainsPutRequestBodyGeoJsonMember3());
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember1 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1
     * @param TerrainsPutRequestBody_geoJsonMember1|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember1 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember1(?TerrainsPutRequestBody_geoJsonMember1 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember1 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember2 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2
     * @param TerrainsPutRequestBody_geoJsonMember2|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember2 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember2(?TerrainsPutRequestBody_geoJsonMember2 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember2 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember3 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3
     * @param TerrainsPutRequestBody_geoJsonMember3|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember3 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember3(?TerrainsPutRequestBody_geoJsonMember3 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember3 = $value;
    }

}
