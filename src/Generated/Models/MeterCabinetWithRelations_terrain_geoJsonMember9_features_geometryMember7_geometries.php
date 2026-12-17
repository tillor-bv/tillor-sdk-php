<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
*/
class MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries {
        $result = new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometries();
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
        }
        return [];
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6());
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember1(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember1 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember2(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember2 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember3(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember3 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember4(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember4 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember5(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember5 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7GeometriesMember6(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7_geometriesMember6 = $value;
    }

}
