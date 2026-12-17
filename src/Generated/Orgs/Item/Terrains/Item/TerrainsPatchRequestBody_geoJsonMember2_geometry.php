<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPatchRequestBody_geoJsonMember2_geometryMember1, TerrainsPatchRequestBody_geoJsonMember2_geometryMember2, TerrainsPatchRequestBody_geoJsonMember2_geometryMember3, TerrainsPatchRequestBody_geoJsonMember2_geometryMember4, TerrainsPatchRequestBody_geoJsonMember2_geometryMember5, TerrainsPatchRequestBody_geoJsonMember2_geometryMember6, TerrainsPatchRequestBody_geoJsonMember2_geometryMember7
*/
class TerrainsPatchRequestBody_geoJsonMember2_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPatchRequestBody_geoJsonMember2_geometryMember1|null $terrainsPatchRequestBody_geoJsonMember2_geometryMember1 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember1
    */
    private ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember1 $terrainsPatchRequestBody_geoJsonMember2_geometryMember1 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember2_geometryMember2|null $terrainsPatchRequestBody_geoJsonMember2_geometryMember2 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember2
    */
    private ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember2 $terrainsPatchRequestBody_geoJsonMember2_geometryMember2 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember2_geometryMember3|null $terrainsPatchRequestBody_geoJsonMember2_geometryMember3 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember3
    */
    private ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember3 $terrainsPatchRequestBody_geoJsonMember2_geometryMember3 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember2_geometryMember4|null $terrainsPatchRequestBody_geoJsonMember2_geometryMember4 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember4
    */
    private ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember4 $terrainsPatchRequestBody_geoJsonMember2_geometryMember4 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember2_geometryMember5|null $terrainsPatchRequestBody_geoJsonMember2_geometryMember5 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember5
    */
    private ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember5 $terrainsPatchRequestBody_geoJsonMember2_geometryMember5 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember2_geometryMember6|null $terrainsPatchRequestBody_geoJsonMember2_geometryMember6 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember6
    */
    private ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember6 $terrainsPatchRequestBody_geoJsonMember2_geometryMember6 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember2_geometryMember7|null $terrainsPatchRequestBody_geoJsonMember2_geometryMember7 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember7
    */
    private ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember7 $terrainsPatchRequestBody_geoJsonMember2_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPatchRequestBody_geoJsonMember2_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPatchRequestBody_geoJsonMember2_geometry {
        $result = new TerrainsPatchRequestBody_geoJsonMember2_geometry();
        $result->setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember1(new TerrainsPatchRequestBody_geoJsonMember2_geometryMember1());
        $result->setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember2(new TerrainsPatchRequestBody_geoJsonMember2_geometryMember2());
        $result->setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember3(new TerrainsPatchRequestBody_geoJsonMember2_geometryMember3());
        $result->setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember4(new TerrainsPatchRequestBody_geoJsonMember2_geometryMember4());
        $result->setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember5(new TerrainsPatchRequestBody_geoJsonMember2_geometryMember5());
        $result->setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember6(new TerrainsPatchRequestBody_geoJsonMember2_geometryMember6());
        $result->setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember7(new TerrainsPatchRequestBody_geoJsonMember2_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember1() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember2() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember3() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember4() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember5() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember6() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember1(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember2(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember3(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember4(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember5(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember6(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember7());
        }
        return [];
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember1 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember1
     * @return TerrainsPatchRequestBody_geoJsonMember2_geometryMember1|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember1(): ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember1 {
        return $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember1;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember2 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember2
     * @return TerrainsPatchRequestBody_geoJsonMember2_geometryMember2|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember2(): ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember2 {
        return $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember2;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember3 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember3
     * @return TerrainsPatchRequestBody_geoJsonMember2_geometryMember3|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember3(): ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember3 {
        return $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember3;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember4 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember4
     * @return TerrainsPatchRequestBody_geoJsonMember2_geometryMember4|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember4(): ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember4 {
        return $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember4;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember5 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember5
     * @return TerrainsPatchRequestBody_geoJsonMember2_geometryMember5|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember5(): ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember5 {
        return $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember5;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember6 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember6
     * @return TerrainsPatchRequestBody_geoJsonMember2_geometryMember6|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember6(): ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember6 {
        return $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember6;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember7 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember7
     * @return TerrainsPatchRequestBody_geoJsonMember2_geometryMember7|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember7(): ?TerrainsPatchRequestBody_geoJsonMember2_geometryMember7 {
        return $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember1(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember2(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember3(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember4(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember5(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember6(), $this->getTerrainsPatchRequestBodyGeoJsonMember2GeometryMember7());
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember1 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember1
     * @param TerrainsPatchRequestBody_geoJsonMember2_geometryMember1|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember2_geometryMember1 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember1(?TerrainsPatchRequestBody_geoJsonMember2_geometryMember1 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember1 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember2 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember2
     * @param TerrainsPatchRequestBody_geoJsonMember2_geometryMember2|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember2_geometryMember2 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember2(?TerrainsPatchRequestBody_geoJsonMember2_geometryMember2 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember2 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember3 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember3
     * @param TerrainsPatchRequestBody_geoJsonMember2_geometryMember3|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember2_geometryMember3 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember3(?TerrainsPatchRequestBody_geoJsonMember2_geometryMember3 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember3 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember4 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember4
     * @param TerrainsPatchRequestBody_geoJsonMember2_geometryMember4|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember2_geometryMember4 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember4(?TerrainsPatchRequestBody_geoJsonMember2_geometryMember4 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember4 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember5 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember5
     * @param TerrainsPatchRequestBody_geoJsonMember2_geometryMember5|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember2_geometryMember5 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember5(?TerrainsPatchRequestBody_geoJsonMember2_geometryMember5 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember5 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember6 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember6
     * @param TerrainsPatchRequestBody_geoJsonMember2_geometryMember6|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember2_geometryMember6 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember6(?TerrainsPatchRequestBody_geoJsonMember2_geometryMember6 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember6 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember2_geometryMember7 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember2_geometryMember7
     * @param TerrainsPatchRequestBody_geoJsonMember2_geometryMember7|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember2_geometryMember7 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember2GeometryMember7(?TerrainsPatchRequestBody_geoJsonMember2_geometryMember7 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember2_geometryMember7 = $value;
    }

}
