<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MeterCabinetWithRelations_terrain_geoJsonMember1, MeterCabinetWithRelations_terrain_geoJsonMember2, MeterCabinetWithRelations_terrain_geoJsonMember3, MeterCabinetWithRelations_terrain_geoJsonMember4
*/
class MeterCabinetWithRelations_terrain_geoJson implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember1|null $meterCabinetWithRelations_terrain_geoJsonMember1 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember1
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember1 $meterCabinetWithRelations_terrain_geoJsonMember1 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember2|null $meterCabinetWithRelations_terrain_geoJsonMember2 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember2
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember2 $meterCabinetWithRelations_terrain_geoJsonMember2 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember3|null $meterCabinetWithRelations_terrain_geoJsonMember3 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember3
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember3 $meterCabinetWithRelations_terrain_geoJsonMember3 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember4|null $meterCabinetWithRelations_terrain_geoJsonMember4 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember4
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember4 $meterCabinetWithRelations_terrain_geoJsonMember4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterCabinetWithRelations_terrain_geoJson
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterCabinetWithRelations_terrain_geoJson {
        $result = new MeterCabinetWithRelations_terrain_geoJson();
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember1(new MeterCabinetWithRelations_terrain_geoJsonMember1());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember2(new MeterCabinetWithRelations_terrain_geoJsonMember2());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember3(new MeterCabinetWithRelations_terrain_geoJsonMember3());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember4(new MeterCabinetWithRelations_terrain_geoJsonMember4());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMeterCabinetWithRelationsTerrainGeoJsonMember1() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember2() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember3() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMeterCabinetWithRelationsTerrainGeoJsonMember1(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember2(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember3(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember4());
        }
        return [];
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember1 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember1
     * @return MeterCabinetWithRelations_terrain_geoJsonMember1|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember1(): ?MeterCabinetWithRelations_terrain_geoJsonMember1 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember1;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember2 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember2
     * @return MeterCabinetWithRelations_terrain_geoJsonMember2|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember2(): ?MeterCabinetWithRelations_terrain_geoJsonMember2 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember2;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember3 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember3
     * @return MeterCabinetWithRelations_terrain_geoJsonMember3|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember3(): ?MeterCabinetWithRelations_terrain_geoJsonMember3 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember3;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember4 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember4
     * @return MeterCabinetWithRelations_terrain_geoJsonMember4|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember4(): ?MeterCabinetWithRelations_terrain_geoJsonMember4 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember4;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMeterCabinetWithRelationsTerrainGeoJsonMember1(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember2(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember3(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember4());
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember1 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember1
     * @param MeterCabinetWithRelations_terrain_geoJsonMember1|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember1 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember1(?MeterCabinetWithRelations_terrain_geoJsonMember1 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember1 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember2 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember2
     * @param MeterCabinetWithRelations_terrain_geoJsonMember2|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember2 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember2(?MeterCabinetWithRelations_terrain_geoJsonMember2 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember2 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember3 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember3
     * @param MeterCabinetWithRelations_terrain_geoJsonMember3|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember3 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember3(?MeterCabinetWithRelations_terrain_geoJsonMember3 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember3 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember4 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember4
     * @param MeterCabinetWithRelations_terrain_geoJsonMember4|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember4 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember4(?MeterCabinetWithRelations_terrain_geoJsonMember4 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember4 = $value;
    }

}
