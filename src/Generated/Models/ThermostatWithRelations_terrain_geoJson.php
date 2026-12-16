<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ThermostatWithRelations_terrain_geoJsonMember1, ThermostatWithRelations_terrain_geoJsonMember2, ThermostatWithRelations_terrain_geoJsonMember3, ThermostatWithRelations_terrain_geoJsonMember4
*/
class ThermostatWithRelations_terrain_geoJson implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember1|null $thermostatWithRelations_terrain_geoJsonMember1 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember1
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember1 $thermostatWithRelations_terrain_geoJsonMember1 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember2|null $thermostatWithRelations_terrain_geoJsonMember2 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember2
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember2 $thermostatWithRelations_terrain_geoJsonMember2 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember3|null $thermostatWithRelations_terrain_geoJsonMember3 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember3
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember3 $thermostatWithRelations_terrain_geoJsonMember3 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember4|null $thermostatWithRelations_terrain_geoJsonMember4 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember4
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember4 $thermostatWithRelations_terrain_geoJsonMember4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ThermostatWithRelations_terrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ThermostatWithRelations_terrain_geoJson {
        $result = new ThermostatWithRelations_terrain_geoJson();
        $result->setThermostatWithRelationsTerrainGeoJsonMember1(new ThermostatWithRelations_terrain_geoJsonMember1());
        $result->setThermostatWithRelationsTerrainGeoJsonMember2(new ThermostatWithRelations_terrain_geoJsonMember2());
        $result->setThermostatWithRelationsTerrainGeoJsonMember3(new ThermostatWithRelations_terrain_geoJsonMember3());
        $result->setThermostatWithRelationsTerrainGeoJsonMember4(new ThermostatWithRelations_terrain_geoJsonMember4());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getThermostatWithRelationsTerrainGeoJsonMember1() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember2() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember3() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getThermostatWithRelationsTerrainGeoJsonMember1(), $this->getThermostatWithRelationsTerrainGeoJsonMember2(), $this->getThermostatWithRelationsTerrainGeoJsonMember3(), $this->getThermostatWithRelationsTerrainGeoJsonMember4());
        }
        return [];
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember1 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember1
     * @return ThermostatWithRelations_terrain_geoJsonMember1|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember1(): ?ThermostatWithRelations_terrain_geoJsonMember1 {
        return $this->thermostatWithRelations_terrain_geoJsonMember1;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember2 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember2
     * @return ThermostatWithRelations_terrain_geoJsonMember2|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember2(): ?ThermostatWithRelations_terrain_geoJsonMember2 {
        return $this->thermostatWithRelations_terrain_geoJsonMember2;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember3 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember3
     * @return ThermostatWithRelations_terrain_geoJsonMember3|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember3(): ?ThermostatWithRelations_terrain_geoJsonMember3 {
        return $this->thermostatWithRelations_terrain_geoJsonMember3;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember4 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember4
     * @return ThermostatWithRelations_terrain_geoJsonMember4|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember4(): ?ThermostatWithRelations_terrain_geoJsonMember4 {
        return $this->thermostatWithRelations_terrain_geoJsonMember4;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getThermostatWithRelationsTerrainGeoJsonMember1(), $this->getThermostatWithRelationsTerrainGeoJsonMember2(), $this->getThermostatWithRelationsTerrainGeoJsonMember3(), $this->getThermostatWithRelationsTerrainGeoJsonMember4());
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember1 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember1
     * @param ThermostatWithRelations_terrain_geoJsonMember1|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember1 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember1(?ThermostatWithRelations_terrain_geoJsonMember1 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember2 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember2
     * @param ThermostatWithRelations_terrain_geoJsonMember2|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember2 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember2(?ThermostatWithRelations_terrain_geoJsonMember2 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember3 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember3
     * @param ThermostatWithRelations_terrain_geoJsonMember3|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember3 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember3(?ThermostatWithRelations_terrain_geoJsonMember3 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember4 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember4
     * @param ThermostatWithRelations_terrain_geoJsonMember4|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember4 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember4(?ThermostatWithRelations_terrain_geoJsonMember4 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember4 = $value;
    }

}
