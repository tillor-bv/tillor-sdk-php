<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1, Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2, Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3, Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4, Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5, Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class Terrain_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Terrain_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Terrain_geoJsonMember9_features_geometryMember7_geometries {
        $result = new Terrain_geoJsonMember9_features_geometryMember7_geometries();
        $result->setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?Terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
