<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Terrain_geoJsonMember8_geometryMember1, Terrain_geoJsonMember8_geometryMember2, Terrain_geoJsonMember8_geometryMember3, Terrain_geoJsonMember8_geometryMember4, Terrain_geoJsonMember8_geometryMember5, Terrain_geoJsonMember8_geometryMember6, Terrain_geoJsonMember8_geometryMember7
*/
class Terrain_geoJsonMember8_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var Terrain_geoJsonMember8_geometryMember1|null $terrain_geoJsonMember8_geometryMember1 Composed type representation for type Terrain_geoJsonMember8_geometryMember1
    */
    private ?Terrain_geoJsonMember8_geometryMember1 $terrain_geoJsonMember8_geometryMember1 = null;
    
    /**
     * @var Terrain_geoJsonMember8_geometryMember2|null $terrain_geoJsonMember8_geometryMember2 Composed type representation for type Terrain_geoJsonMember8_geometryMember2
    */
    private ?Terrain_geoJsonMember8_geometryMember2 $terrain_geoJsonMember8_geometryMember2 = null;
    
    /**
     * @var Terrain_geoJsonMember8_geometryMember3|null $terrain_geoJsonMember8_geometryMember3 Composed type representation for type Terrain_geoJsonMember8_geometryMember3
    */
    private ?Terrain_geoJsonMember8_geometryMember3 $terrain_geoJsonMember8_geometryMember3 = null;
    
    /**
     * @var Terrain_geoJsonMember8_geometryMember4|null $terrain_geoJsonMember8_geometryMember4 Composed type representation for type Terrain_geoJsonMember8_geometryMember4
    */
    private ?Terrain_geoJsonMember8_geometryMember4 $terrain_geoJsonMember8_geometryMember4 = null;
    
    /**
     * @var Terrain_geoJsonMember8_geometryMember5|null $terrain_geoJsonMember8_geometryMember5 Composed type representation for type Terrain_geoJsonMember8_geometryMember5
    */
    private ?Terrain_geoJsonMember8_geometryMember5 $terrain_geoJsonMember8_geometryMember5 = null;
    
    /**
     * @var Terrain_geoJsonMember8_geometryMember6|null $terrain_geoJsonMember8_geometryMember6 Composed type representation for type Terrain_geoJsonMember8_geometryMember6
    */
    private ?Terrain_geoJsonMember8_geometryMember6 $terrain_geoJsonMember8_geometryMember6 = null;
    
    /**
     * @var Terrain_geoJsonMember8_geometryMember7|null $terrain_geoJsonMember8_geometryMember7 Composed type representation for type Terrain_geoJsonMember8_geometryMember7
    */
    private ?Terrain_geoJsonMember8_geometryMember7 $terrain_geoJsonMember8_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Terrain_geoJsonMember8_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Terrain_geoJsonMember8_geometry {
        $result = new Terrain_geoJsonMember8_geometry();
        $result->setTerrainGeoJsonMember8GeometryMember1(new Terrain_geoJsonMember8_geometryMember1());
        $result->setTerrainGeoJsonMember8GeometryMember2(new Terrain_geoJsonMember8_geometryMember2());
        $result->setTerrainGeoJsonMember8GeometryMember3(new Terrain_geoJsonMember8_geometryMember3());
        $result->setTerrainGeoJsonMember8GeometryMember4(new Terrain_geoJsonMember8_geometryMember4());
        $result->setTerrainGeoJsonMember8GeometryMember5(new Terrain_geoJsonMember8_geometryMember5());
        $result->setTerrainGeoJsonMember8GeometryMember6(new Terrain_geoJsonMember8_geometryMember6());
        $result->setTerrainGeoJsonMember8GeometryMember7(new Terrain_geoJsonMember8_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainGeoJsonMember8GeometryMember1() !== null || $this->getTerrainGeoJsonMember8GeometryMember2() !== null || $this->getTerrainGeoJsonMember8GeometryMember3() !== null || $this->getTerrainGeoJsonMember8GeometryMember4() !== null || $this->getTerrainGeoJsonMember8GeometryMember5() !== null || $this->getTerrainGeoJsonMember8GeometryMember6() !== null || $this->getTerrainGeoJsonMember8GeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainGeoJsonMember8GeometryMember1(), $this->getTerrainGeoJsonMember8GeometryMember2(), $this->getTerrainGeoJsonMember8GeometryMember3(), $this->getTerrainGeoJsonMember8GeometryMember4(), $this->getTerrainGeoJsonMember8GeometryMember5(), $this->getTerrainGeoJsonMember8GeometryMember6(), $this->getTerrainGeoJsonMember8GeometryMember7());
        }
        return [];
    }

    /**
     * Gets the Terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember1
     * @return Terrain_geoJsonMember8_geometryMember1|null
    */
    public function getTerrainGeoJsonMember8GeometryMember1(): ?Terrain_geoJsonMember8_geometryMember1 {
        return $this->terrain_geoJsonMember8_geometryMember1;
    }

    /**
     * Gets the Terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember2
     * @return Terrain_geoJsonMember8_geometryMember2|null
    */
    public function getTerrainGeoJsonMember8GeometryMember2(): ?Terrain_geoJsonMember8_geometryMember2 {
        return $this->terrain_geoJsonMember8_geometryMember2;
    }

    /**
     * Gets the Terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember3
     * @return Terrain_geoJsonMember8_geometryMember3|null
    */
    public function getTerrainGeoJsonMember8GeometryMember3(): ?Terrain_geoJsonMember8_geometryMember3 {
        return $this->terrain_geoJsonMember8_geometryMember3;
    }

    /**
     * Gets the Terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember4
     * @return Terrain_geoJsonMember8_geometryMember4|null
    */
    public function getTerrainGeoJsonMember8GeometryMember4(): ?Terrain_geoJsonMember8_geometryMember4 {
        return $this->terrain_geoJsonMember8_geometryMember4;
    }

    /**
     * Gets the Terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember5
     * @return Terrain_geoJsonMember8_geometryMember5|null
    */
    public function getTerrainGeoJsonMember8GeometryMember5(): ?Terrain_geoJsonMember8_geometryMember5 {
        return $this->terrain_geoJsonMember8_geometryMember5;
    }

    /**
     * Gets the Terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember6
     * @return Terrain_geoJsonMember8_geometryMember6|null
    */
    public function getTerrainGeoJsonMember8GeometryMember6(): ?Terrain_geoJsonMember8_geometryMember6 {
        return $this->terrain_geoJsonMember8_geometryMember6;
    }

    /**
     * Gets the Terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember7
     * @return Terrain_geoJsonMember8_geometryMember7|null
    */
    public function getTerrainGeoJsonMember8GeometryMember7(): ?Terrain_geoJsonMember8_geometryMember7 {
        return $this->terrain_geoJsonMember8_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainGeoJsonMember8GeometryMember1(), $this->getTerrainGeoJsonMember8GeometryMember2(), $this->getTerrainGeoJsonMember8GeometryMember3(), $this->getTerrainGeoJsonMember8GeometryMember4(), $this->getTerrainGeoJsonMember8GeometryMember5(), $this->getTerrainGeoJsonMember8GeometryMember6(), $this->getTerrainGeoJsonMember8GeometryMember7());
    }

    /**
     * Sets the Terrain_geoJsonMember8_geometryMember1 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember1
     * @param Terrain_geoJsonMember8_geometryMember1|null $value Value to set for the Terrain_geoJsonMember8_geometryMember1 property.
    */
    public function setTerrainGeoJsonMember8GeometryMember1(?Terrain_geoJsonMember8_geometryMember1 $value): void {
        $this->terrain_geoJsonMember8_geometryMember1 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember8_geometryMember2 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember2
     * @param Terrain_geoJsonMember8_geometryMember2|null $value Value to set for the Terrain_geoJsonMember8_geometryMember2 property.
    */
    public function setTerrainGeoJsonMember8GeometryMember2(?Terrain_geoJsonMember8_geometryMember2 $value): void {
        $this->terrain_geoJsonMember8_geometryMember2 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember8_geometryMember3 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember3
     * @param Terrain_geoJsonMember8_geometryMember3|null $value Value to set for the Terrain_geoJsonMember8_geometryMember3 property.
    */
    public function setTerrainGeoJsonMember8GeometryMember3(?Terrain_geoJsonMember8_geometryMember3 $value): void {
        $this->terrain_geoJsonMember8_geometryMember3 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember8_geometryMember4 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember4
     * @param Terrain_geoJsonMember8_geometryMember4|null $value Value to set for the Terrain_geoJsonMember8_geometryMember4 property.
    */
    public function setTerrainGeoJsonMember8GeometryMember4(?Terrain_geoJsonMember8_geometryMember4 $value): void {
        $this->terrain_geoJsonMember8_geometryMember4 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember8_geometryMember5 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember5
     * @param Terrain_geoJsonMember8_geometryMember5|null $value Value to set for the Terrain_geoJsonMember8_geometryMember5 property.
    */
    public function setTerrainGeoJsonMember8GeometryMember5(?Terrain_geoJsonMember8_geometryMember5 $value): void {
        $this->terrain_geoJsonMember8_geometryMember5 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember8_geometryMember6 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember6
     * @param Terrain_geoJsonMember8_geometryMember6|null $value Value to set for the Terrain_geoJsonMember8_geometryMember6 property.
    */
    public function setTerrainGeoJsonMember8GeometryMember6(?Terrain_geoJsonMember8_geometryMember6 $value): void {
        $this->terrain_geoJsonMember8_geometryMember6 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember8_geometryMember7 property value. Composed type representation for type Terrain_geoJsonMember8_geometryMember7
     * @param Terrain_geoJsonMember8_geometryMember7|null $value Value to set for the Terrain_geoJsonMember8_geometryMember7 property.
    */
    public function setTerrainGeoJsonMember8GeometryMember7(?Terrain_geoJsonMember8_geometryMember7 $value): void {
        $this->terrain_geoJsonMember8_geometryMember7 = $value;
    }

}
