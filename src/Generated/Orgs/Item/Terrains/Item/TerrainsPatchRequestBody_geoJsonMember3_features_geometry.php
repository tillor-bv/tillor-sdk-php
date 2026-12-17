<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7
*/
class TerrainsPatchRequestBody_geoJsonMember3_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember1 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember1 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember2 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember2 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember3 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember3 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember4 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember4 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember5 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember5 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember6 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember6 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPatchRequestBody_geoJsonMember3_features_geometry {
        $result = new TerrainsPatchRequestBody_geoJsonMember3_features_geometry();
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember1(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember2(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember3(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember4(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember5(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember6(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember1() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember2() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember3() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember4() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember5() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember6() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember1(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember2(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember3(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember4(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember5(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember6(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember1(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember1;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember2(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember2;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember3(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember3;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember4(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember4;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember5(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember5;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember6(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember6;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember1(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember2(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember3(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember4(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember5(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember6(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7());
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember1(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember1 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember1 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember2(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember2 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember2 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember3(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember3 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember3 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember4(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember4 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember4 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember5(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember5 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember5 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember6(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember6 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember6 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7 = $value;
    }

}
