<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6, MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7
*/
class MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometry implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7|null $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7 $meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometry {
        $result = new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometry();
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(new MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7());
        }
        return [];
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(): ?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7());
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember1(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember1 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember2(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember2 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember3(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember3 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember4(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember4 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember5(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember5 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember6(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember6 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9FeaturesGeometryMember7(?MeterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9_features_geometryMember7 = $value;
    }

}
