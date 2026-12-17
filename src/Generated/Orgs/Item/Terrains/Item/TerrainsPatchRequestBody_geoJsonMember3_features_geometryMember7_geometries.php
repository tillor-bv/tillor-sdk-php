<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5, TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6
*/
class TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6|null $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6 Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6
    */
    private ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6 $terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometries {
        $result = new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometries();
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember1(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember2(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember3(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember4(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember5(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5());
        $result->setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember6(new TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember1() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember2() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember3() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember4() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember5() !== null || $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember1(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember2(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember3(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember4(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember5(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember1(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember2(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember3(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember4(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember5(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6
     * @return TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6|null
    */
    public function getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember6(): ?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6 {
        return $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember1(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember2(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember3(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember4(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember5(), $this->getTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember1(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember2(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember3(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember4(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember5(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6 property value. Composed type representation for type TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6
     * @param TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6|null $value Value to set for the TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6 property.
    */
    public function setTerrainsPatchRequestBodyGeoJsonMember3FeaturesGeometryMember7GeometriesMember6(?TerrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6 $value): void {
        $this->terrainsPatchRequestBody_geoJsonMember3_features_geometryMember7_geometriesMember6 = $value;
    }

}
