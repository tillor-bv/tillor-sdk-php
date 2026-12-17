<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPutRequestBody_geoJsonMember1_geometriesMember1, TerrainsPutRequestBody_geoJsonMember1_geometriesMember2, TerrainsPutRequestBody_geoJsonMember1_geometriesMember3, TerrainsPutRequestBody_geoJsonMember1_geometriesMember4, TerrainsPutRequestBody_geoJsonMember1_geometriesMember5, TerrainsPutRequestBody_geoJsonMember1_geometriesMember6
*/
class TerrainsPutRequestBody_geoJsonMember1_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPutRequestBody_geoJsonMember1_geometriesMember1|null $terrainsPutRequestBody_geoJsonMember1_geometriesMember1 Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember1
    */
    private ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember1 $terrainsPutRequestBody_geoJsonMember1_geometriesMember1 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember1_geometriesMember2|null $terrainsPutRequestBody_geoJsonMember1_geometriesMember2 Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember2
    */
    private ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember2 $terrainsPutRequestBody_geoJsonMember1_geometriesMember2 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember1_geometriesMember3|null $terrainsPutRequestBody_geoJsonMember1_geometriesMember3 Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember3
    */
    private ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember3 $terrainsPutRequestBody_geoJsonMember1_geometriesMember3 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember1_geometriesMember4|null $terrainsPutRequestBody_geoJsonMember1_geometriesMember4 Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember4
    */
    private ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember4 $terrainsPutRequestBody_geoJsonMember1_geometriesMember4 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember1_geometriesMember5|null $terrainsPutRequestBody_geoJsonMember1_geometriesMember5 Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember5
    */
    private ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember5 $terrainsPutRequestBody_geoJsonMember1_geometriesMember5 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember1_geometriesMember6|null $terrainsPutRequestBody_geoJsonMember1_geometriesMember6 Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember6
    */
    private ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember6 $terrainsPutRequestBody_geoJsonMember1_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPutRequestBody_geoJsonMember1_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPutRequestBody_geoJsonMember1_geometries {
        $result = new TerrainsPutRequestBody_geoJsonMember1_geometries();
        $result->setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember1(new TerrainsPutRequestBody_geoJsonMember1_geometriesMember1());
        $result->setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember2(new TerrainsPutRequestBody_geoJsonMember1_geometriesMember2());
        $result->setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember3(new TerrainsPutRequestBody_geoJsonMember1_geometriesMember3());
        $result->setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember4(new TerrainsPutRequestBody_geoJsonMember1_geometriesMember4());
        $result->setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember5(new TerrainsPutRequestBody_geoJsonMember1_geometriesMember5());
        $result->setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember6(new TerrainsPutRequestBody_geoJsonMember1_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember1() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember2() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember3() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember4() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember5() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember1(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember2(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember3(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember4(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember5(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember1 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember1
     * @return TerrainsPutRequestBody_geoJsonMember1_geometriesMember1|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember1(): ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember1 {
        return $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember1;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember2 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember2
     * @return TerrainsPutRequestBody_geoJsonMember1_geometriesMember2|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember2(): ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember2 {
        return $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember2;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember3 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember3
     * @return TerrainsPutRequestBody_geoJsonMember1_geometriesMember3|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember3(): ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember3 {
        return $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember3;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember4 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember4
     * @return TerrainsPutRequestBody_geoJsonMember1_geometriesMember4|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember4(): ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember4 {
        return $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember4;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember5 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember5
     * @return TerrainsPutRequestBody_geoJsonMember1_geometriesMember5|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember5(): ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember5 {
        return $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember5;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember6 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember6
     * @return TerrainsPutRequestBody_geoJsonMember1_geometriesMember6|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember6(): ?TerrainsPutRequestBody_geoJsonMember1_geometriesMember6 {
        return $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember1(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember2(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember3(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember4(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember5(), $this->getTerrainsPutRequestBodyGeoJsonMember1GeometriesMember6());
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember1 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember1
     * @param TerrainsPutRequestBody_geoJsonMember1_geometriesMember1|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember1_geometriesMember1 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember1(?TerrainsPutRequestBody_geoJsonMember1_geometriesMember1 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember1 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember2 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember2
     * @param TerrainsPutRequestBody_geoJsonMember1_geometriesMember2|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember1_geometriesMember2 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember2(?TerrainsPutRequestBody_geoJsonMember1_geometriesMember2 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember2 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember3 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember3
     * @param TerrainsPutRequestBody_geoJsonMember1_geometriesMember3|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember1_geometriesMember3 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember3(?TerrainsPutRequestBody_geoJsonMember1_geometriesMember3 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember3 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember4 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember4
     * @param TerrainsPutRequestBody_geoJsonMember1_geometriesMember4|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember1_geometriesMember4 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember4(?TerrainsPutRequestBody_geoJsonMember1_geometriesMember4 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember4 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember5 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember5
     * @param TerrainsPutRequestBody_geoJsonMember1_geometriesMember5|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember1_geometriesMember5 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember5(?TerrainsPutRequestBody_geoJsonMember1_geometriesMember5 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember5 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember1_geometriesMember6 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember1_geometriesMember6
     * @param TerrainsPutRequestBody_geoJsonMember1_geometriesMember6|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember1_geometriesMember6 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember1GeometriesMember6(?TerrainsPutRequestBody_geoJsonMember1_geometriesMember6 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember1_geometriesMember6 = $value;
    }

}
