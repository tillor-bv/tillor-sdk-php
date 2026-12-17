<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5, ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries {
        $result = new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries();
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setThermostatWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?ThermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->thermostatWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
