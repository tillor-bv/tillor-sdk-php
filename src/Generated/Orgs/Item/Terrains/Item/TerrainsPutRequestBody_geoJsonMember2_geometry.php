<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPutRequestBody_geoJsonMember2_geometryMember1, TerrainsPutRequestBody_geoJsonMember2_geometryMember2, TerrainsPutRequestBody_geoJsonMember2_geometryMember3, TerrainsPutRequestBody_geoJsonMember2_geometryMember4, TerrainsPutRequestBody_geoJsonMember2_geometryMember5, TerrainsPutRequestBody_geoJsonMember2_geometryMember6, TerrainsPutRequestBody_geoJsonMember2_geometryMember7
*/
class TerrainsPutRequestBody_geoJsonMember2_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPutRequestBody_geoJsonMember2_geometryMember1|null $terrainsPutRequestBody_geoJsonMember2_geometryMember1 Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember1
    */
    private ?TerrainsPutRequestBody_geoJsonMember2_geometryMember1 $terrainsPutRequestBody_geoJsonMember2_geometryMember1 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember2_geometryMember2|null $terrainsPutRequestBody_geoJsonMember2_geometryMember2 Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember2
    */
    private ?TerrainsPutRequestBody_geoJsonMember2_geometryMember2 $terrainsPutRequestBody_geoJsonMember2_geometryMember2 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember2_geometryMember3|null $terrainsPutRequestBody_geoJsonMember2_geometryMember3 Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember3
    */
    private ?TerrainsPutRequestBody_geoJsonMember2_geometryMember3 $terrainsPutRequestBody_geoJsonMember2_geometryMember3 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember2_geometryMember4|null $terrainsPutRequestBody_geoJsonMember2_geometryMember4 Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember4
    */
    private ?TerrainsPutRequestBody_geoJsonMember2_geometryMember4 $terrainsPutRequestBody_geoJsonMember2_geometryMember4 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember2_geometryMember5|null $terrainsPutRequestBody_geoJsonMember2_geometryMember5 Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember5
    */
    private ?TerrainsPutRequestBody_geoJsonMember2_geometryMember5 $terrainsPutRequestBody_geoJsonMember2_geometryMember5 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember2_geometryMember6|null $terrainsPutRequestBody_geoJsonMember2_geometryMember6 Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember6
    */
    private ?TerrainsPutRequestBody_geoJsonMember2_geometryMember6 $terrainsPutRequestBody_geoJsonMember2_geometryMember6 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember2_geometryMember7|null $terrainsPutRequestBody_geoJsonMember2_geometryMember7 Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember7
    */
    private ?TerrainsPutRequestBody_geoJsonMember2_geometryMember7 $terrainsPutRequestBody_geoJsonMember2_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPutRequestBody_geoJsonMember2_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPutRequestBody_geoJsonMember2_geometry {
        $result = new TerrainsPutRequestBody_geoJsonMember2_geometry();
        $result->setTerrainsPutRequestBodyGeoJsonMember2GeometryMember1(new TerrainsPutRequestBody_geoJsonMember2_geometryMember1());
        $result->setTerrainsPutRequestBodyGeoJsonMember2GeometryMember2(new TerrainsPutRequestBody_geoJsonMember2_geometryMember2());
        $result->setTerrainsPutRequestBodyGeoJsonMember2GeometryMember3(new TerrainsPutRequestBody_geoJsonMember2_geometryMember3());
        $result->setTerrainsPutRequestBodyGeoJsonMember2GeometryMember4(new TerrainsPutRequestBody_geoJsonMember2_geometryMember4());
        $result->setTerrainsPutRequestBodyGeoJsonMember2GeometryMember5(new TerrainsPutRequestBody_geoJsonMember2_geometryMember5());
        $result->setTerrainsPutRequestBodyGeoJsonMember2GeometryMember6(new TerrainsPutRequestBody_geoJsonMember2_geometryMember6());
        $result->setTerrainsPutRequestBodyGeoJsonMember2GeometryMember7(new TerrainsPutRequestBody_geoJsonMember2_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember1() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember2() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember3() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember4() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember5() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember6() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember1(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember2(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember3(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember4(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember5(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember6(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember7());
        }
        return [];
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember2_geometryMember1 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember1
     * @return TerrainsPutRequestBody_geoJsonMember2_geometryMember1|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember2GeometryMember1(): ?TerrainsPutRequestBody_geoJsonMember2_geometryMember1 {
        return $this->terrainsPutRequestBody_geoJsonMember2_geometryMember1;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember2_geometryMember2 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember2
     * @return TerrainsPutRequestBody_geoJsonMember2_geometryMember2|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember2GeometryMember2(): ?TerrainsPutRequestBody_geoJsonMember2_geometryMember2 {
        return $this->terrainsPutRequestBody_geoJsonMember2_geometryMember2;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember2_geometryMember3 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember3
     * @return TerrainsPutRequestBody_geoJsonMember2_geometryMember3|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember2GeometryMember3(): ?TerrainsPutRequestBody_geoJsonMember2_geometryMember3 {
        return $this->terrainsPutRequestBody_geoJsonMember2_geometryMember3;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember2_geometryMember4 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember4
     * @return TerrainsPutRequestBody_geoJsonMember2_geometryMember4|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember2GeometryMember4(): ?TerrainsPutRequestBody_geoJsonMember2_geometryMember4 {
        return $this->terrainsPutRequestBody_geoJsonMember2_geometryMember4;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember2_geometryMember5 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember5
     * @return TerrainsPutRequestBody_geoJsonMember2_geometryMember5|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember2GeometryMember5(): ?TerrainsPutRequestBody_geoJsonMember2_geometryMember5 {
        return $this->terrainsPutRequestBody_geoJsonMember2_geometryMember5;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember2_geometryMember6 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember6
     * @return TerrainsPutRequestBody_geoJsonMember2_geometryMember6|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember2GeometryMember6(): ?TerrainsPutRequestBody_geoJsonMember2_geometryMember6 {
        return $this->terrainsPutRequestBody_geoJsonMember2_geometryMember6;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember2_geometryMember7 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember7
     * @return TerrainsPutRequestBody_geoJsonMember2_geometryMember7|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember2GeometryMember7(): ?TerrainsPutRequestBody_geoJsonMember2_geometryMember7 {
        return $this->terrainsPutRequestBody_geoJsonMember2_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember1(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember2(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember3(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember4(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember5(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember6(), $this->getTerrainsPutRequestBodyGeoJsonMember2GeometryMember7());
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember2_geometryMember1 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember1
     * @param TerrainsPutRequestBody_geoJsonMember2_geometryMember1|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember2_geometryMember1 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember2GeometryMember1(?TerrainsPutRequestBody_geoJsonMember2_geometryMember1 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember2_geometryMember1 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember2_geometryMember2 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember2
     * @param TerrainsPutRequestBody_geoJsonMember2_geometryMember2|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember2_geometryMember2 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember2GeometryMember2(?TerrainsPutRequestBody_geoJsonMember2_geometryMember2 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember2_geometryMember2 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember2_geometryMember3 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember3
     * @param TerrainsPutRequestBody_geoJsonMember2_geometryMember3|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember2_geometryMember3 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember2GeometryMember3(?TerrainsPutRequestBody_geoJsonMember2_geometryMember3 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember2_geometryMember3 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember2_geometryMember4 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember4
     * @param TerrainsPutRequestBody_geoJsonMember2_geometryMember4|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember2_geometryMember4 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember2GeometryMember4(?TerrainsPutRequestBody_geoJsonMember2_geometryMember4 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember2_geometryMember4 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember2_geometryMember5 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember5
     * @param TerrainsPutRequestBody_geoJsonMember2_geometryMember5|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember2_geometryMember5 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember2GeometryMember5(?TerrainsPutRequestBody_geoJsonMember2_geometryMember5 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember2_geometryMember5 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember2_geometryMember6 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember6
     * @param TerrainsPutRequestBody_geoJsonMember2_geometryMember6|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember2_geometryMember6 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember2GeometryMember6(?TerrainsPutRequestBody_geoJsonMember2_geometryMember6 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember2_geometryMember6 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember2_geometryMember7 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember2_geometryMember7
     * @param TerrainsPutRequestBody_geoJsonMember2_geometryMember7|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember2_geometryMember7 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember2GeometryMember7(?TerrainsPutRequestBody_geoJsonMember2_geometryMember7 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember2_geometryMember7 = $value;
    }

}
