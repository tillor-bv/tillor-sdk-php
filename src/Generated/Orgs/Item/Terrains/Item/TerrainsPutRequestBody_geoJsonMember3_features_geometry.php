<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1, TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2, TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3, TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4, TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5, TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6, TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7
*/
class TerrainsPutRequestBody_geoJsonMember3_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1|null $terrainsPutRequestBody_geoJsonMember3_features_geometryMember1 Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1
    */
    private ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1 $terrainsPutRequestBody_geoJsonMember3_features_geometryMember1 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2|null $terrainsPutRequestBody_geoJsonMember3_features_geometryMember2 Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2
    */
    private ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2 $terrainsPutRequestBody_geoJsonMember3_features_geometryMember2 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3|null $terrainsPutRequestBody_geoJsonMember3_features_geometryMember3 Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3
    */
    private ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3 $terrainsPutRequestBody_geoJsonMember3_features_geometryMember3 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4|null $terrainsPutRequestBody_geoJsonMember3_features_geometryMember4 Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4
    */
    private ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4 $terrainsPutRequestBody_geoJsonMember3_features_geometryMember4 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5|null $terrainsPutRequestBody_geoJsonMember3_features_geometryMember5 Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5
    */
    private ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5 $terrainsPutRequestBody_geoJsonMember3_features_geometryMember5 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6|null $terrainsPutRequestBody_geoJsonMember3_features_geometryMember6 Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6
    */
    private ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6 $terrainsPutRequestBody_geoJsonMember3_features_geometryMember6 = null;
    
    /**
     * @var TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7|null $terrainsPutRequestBody_geoJsonMember3_features_geometryMember7 Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7
    */
    private ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7 $terrainsPutRequestBody_geoJsonMember3_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPutRequestBody_geoJsonMember3_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPutRequestBody_geoJsonMember3_features_geometry {
        $result = new TerrainsPutRequestBody_geoJsonMember3_features_geometry();
        $result->setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember1(new TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1());
        $result->setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember2(new TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2());
        $result->setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember3(new TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3());
        $result->setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember4(new TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4());
        $result->setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember5(new TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5());
        $result->setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember6(new TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6());
        $result->setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember7(new TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember1() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember2() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember3() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember4() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember5() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember6() !== null || $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember1(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember2(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember3(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember4(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember5(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember6(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1
     * @return TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember1(): ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1 {
        return $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember1;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2
     * @return TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember2(): ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2 {
        return $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember2;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3
     * @return TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember3(): ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3 {
        return $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember3;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4
     * @return TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember4(): ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4 {
        return $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember4;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5
     * @return TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember5(): ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5 {
        return $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember5;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6
     * @return TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember6(): ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6 {
        return $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember6;
    }

    /**
     * Gets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7
     * @return TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7|null
    */
    public function getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember7(): ?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7 {
        return $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember1(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember2(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember3(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember4(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember5(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember6(), $this->getTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember7());
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1
     * @param TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember1(?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember1 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember1 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2
     * @param TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember2(?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember2 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember2 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3
     * @param TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember3(?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember3 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember3 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4
     * @param TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember4(?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember4 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember4 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5
     * @param TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember5(?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember5 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember5 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6
     * @param TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember6(?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember6 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember6 = $value;
    }

    /**
     * Sets the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7 property value. Composed type representation for type TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7
     * @param TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7|null $value Value to set for the TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7 property.
    */
    public function setTerrainsPutRequestBodyGeoJsonMember3FeaturesGeometryMember7(?TerrainsPutRequestBody_geoJsonMember3_features_geometryMember7 $value): void {
        $this->terrainsPutRequestBody_geoJsonMember3_features_geometryMember7 = $value;
    }

}
