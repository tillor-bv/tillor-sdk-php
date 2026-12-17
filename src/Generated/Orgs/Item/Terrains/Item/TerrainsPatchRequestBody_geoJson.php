<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPatchRequestBody_geoJsonMember1, TerrainsPatchRequestBody_geoJsonMember2, TerrainsPatchRequestBody_geoJsonMember3
*/
class TerrainsPatchRequestBody_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPatchRequestBody_geoJsonMember1|null $terrainsPatchRequestBody_geoJsonMember1 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember1
    */
    private ?TerrainsPatchRequestBody_geoJsonMember1 $terrainsPatchRequestBody_geoJsonMember1 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember2|null $terrainsPatchRequestBody_geoJsonMember2 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2
    */
    private ?TerrainsPatchRequestBody_geoJsonMember2 $terrainsPatchRequestBody_geoJsonMember2 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3|null $terrainsPatchRequestBody_geoJsonMember3 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3 $terrainsPatchRequestBody_geoJsonMember3 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPatchRequestBody_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPatchRequestBody_geoJson {
        $result = new TerrainsPatchRequestBody_geoJson();
        $result->setTerrainsPatchRequestBodyGeoJsonMember1(new TerrainsPatchRequestBody_geoJsonMember1());
        $result->setTerrainsPatchRequestBodyGeoJsonMember2(new TerrainsPatchRequestBody_geoJsonMember2());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3(new TerrainsPatchRequestBody_geoJsonMember3());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPatchRequestBodyGeoJsonMember1() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember2() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPatchRequestBodyGeoJsonMember1(), $this->getTerrainsPatchRequestBodyGeoJsonMember2(), $this->getTerrainsPatchRequestBodyGeoJsonMember3());
        }
        return [];
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember1 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember1
     * @return TerrainsPatchRequestBody_geoJsonMember1|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember1(): ?TerrainsPatchRequestBody_geoJsonMember1 {
        return $this->terrainsPatchRequestBody_geoJsonMember1;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember2 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2
     * @return TerrainsPatchRequestBody_geoJsonMember2|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember2(): ?TerrainsPatchRequestBody_geoJsonMember2 {
        return $this->terrainsPatchRequestBody_geoJsonMember2;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3
     * @return TerrainsPatchRequestBody_geoJsonMember3|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3(): ?TerrainsPatchRequestBody_geoJsonMember3 {
        return $this->terrainsPatchRequestBody_geoJsonMember3;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPatchRequestBodyGeoJsonMember1(), $this->getTerrainsPatchRequestBodyGeoJsonMember2(), $this->getTerrainsPatchRequestBodyGeoJsonMember3());
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember1 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember1
     * @param TerrainsPatchRequestBody_geoJsonMember1|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember1 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember1(?TerrainsPatchRequestBody_geoJsonMember1 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember1 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember2 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2
     * @param TerrainsPatchRequestBody_geoJsonMember2|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember2 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember2(?TerrainsPatchRequestBody_geoJsonMember2 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember2 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3
     * @param TerrainsPatchRequestBody_geoJsonMember3|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3(?TerrainsPatchRequestBody_geoJsonMember3 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3 = $value;
    }

}
