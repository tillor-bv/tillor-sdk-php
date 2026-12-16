<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Terrain_geoJsonMember1, Terrain_geoJsonMember2, Terrain_geoJsonMember3, Terrain_geoJsonMember4
*/
class Terrain_geoJson implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Terrain_geoJsonMember1|null $terrain_geoJsonMember1 Composed type representation for type Terrain_geoJsonMember1
    */
    private ?Terrain_geoJsonMember1 $terrain_geoJsonMember1 = null;
    
    /**
     * @var Terrain_geoJsonMember2|null $terrain_geoJsonMember2 Composed type representation for type Terrain_geoJsonMember2
    */
    private ?Terrain_geoJsonMember2 $terrain_geoJsonMember2 = null;
    
    /**
     * @var Terrain_geoJsonMember3|null $terrain_geoJsonMember3 Composed type representation for type Terrain_geoJsonMember3
    */
    private ?Terrain_geoJsonMember3 $terrain_geoJsonMember3 = null;
    
    /**
     * @var Terrain_geoJsonMember4|null $terrain_geoJsonMember4 Composed type representation for type Terrain_geoJsonMember4
    */
    private ?Terrain_geoJsonMember4 $terrain_geoJsonMember4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Terrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Terrain_geoJson {
        $result = new Terrain_geoJson();
        $result->setTerrainGeoJsonMember1(new Terrain_geoJsonMember1());
        $result->setTerrainGeoJsonMember2(new Terrain_geoJsonMember2());
        $result->setTerrainGeoJsonMember3(new Terrain_geoJsonMember3());
        $result->setTerrainGeoJsonMember4(new Terrain_geoJsonMember4());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainGeoJsonMember1() !== null || $this->getTerrainGeoJsonMember2() !== null || $this->getTerrainGeoJsonMember3() !== null || $this->getTerrainGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainGeoJsonMember1(), $this->getTerrainGeoJsonMember2(), $this->getTerrainGeoJsonMember3(), $this->getTerrainGeoJsonMember4());
        }
        return [];
    }

    /**
     * Gets the Terrain_geoJsonMember1 property value. Composed type representation for type Terrain_geoJsonMember1
     * @return Terrain_geoJsonMember1|null
    */
    public function getTerrainGeoJsonMember1(): ?Terrain_geoJsonMember1 {
        return $this->terrain_geoJsonMember1;
    }

    /**
     * Gets the Terrain_geoJsonMember2 property value. Composed type representation for type Terrain_geoJsonMember2
     * @return Terrain_geoJsonMember2|null
    */
    public function getTerrainGeoJsonMember2(): ?Terrain_geoJsonMember2 {
        return $this->terrain_geoJsonMember2;
    }

    /**
     * Gets the Terrain_geoJsonMember3 property value. Composed type representation for type Terrain_geoJsonMember3
     * @return Terrain_geoJsonMember3|null
    */
    public function getTerrainGeoJsonMember3(): ?Terrain_geoJsonMember3 {
        return $this->terrain_geoJsonMember3;
    }

    /**
     * Gets the Terrain_geoJsonMember4 property value. Composed type representation for type Terrain_geoJsonMember4
     * @return Terrain_geoJsonMember4|null
    */
    public function getTerrainGeoJsonMember4(): ?Terrain_geoJsonMember4 {
        return $this->terrain_geoJsonMember4;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainGeoJsonMember1(), $this->getTerrainGeoJsonMember2(), $this->getTerrainGeoJsonMember3(), $this->getTerrainGeoJsonMember4());
    }

    /**
     * Sets the Terrain_geoJsonMember1 property value. Composed type representation for type Terrain_geoJsonMember1
     * @param Terrain_geoJsonMember1|null $value Value to set for the Terrain_geoJsonMember1 property.
    */
    public function setTerrainGeoJsonMember1(?Terrain_geoJsonMember1 $value): void {
        $this->terrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember2 property value. Composed type representation for type Terrain_geoJsonMember2
     * @param Terrain_geoJsonMember2|null $value Value to set for the Terrain_geoJsonMember2 property.
    */
    public function setTerrainGeoJsonMember2(?Terrain_geoJsonMember2 $value): void {
        $this->terrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember3 property value. Composed type representation for type Terrain_geoJsonMember3
     * @param Terrain_geoJsonMember3|null $value Value to set for the Terrain_geoJsonMember3 property.
    */
    public function setTerrainGeoJsonMember3(?Terrain_geoJsonMember3 $value): void {
        $this->terrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the Terrain_geoJsonMember4 property value. Composed type representation for type Terrain_geoJsonMember4
     * @param Terrain_geoJsonMember4|null $value Value to set for the Terrain_geoJsonMember4 property.
    */
    public function setTerrainGeoJsonMember4(?Terrain_geoJsonMember4 $value): void {
        $this->terrain_geoJsonMember4 = $value;
    }

}
