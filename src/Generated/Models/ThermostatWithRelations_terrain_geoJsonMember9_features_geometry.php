<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7
*/
class ThermostatWithRelations_terrain_geoJsonMember9_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ThermostatWithRelations_terrain_geoJsonMember9_features_geometry {
        $result = new ThermostatWithRelations_terrain_geoJsonMember9_features_geometry();
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7());
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember1 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember2 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember3 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember4 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember5 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember6 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7 = $value;
    }

}
