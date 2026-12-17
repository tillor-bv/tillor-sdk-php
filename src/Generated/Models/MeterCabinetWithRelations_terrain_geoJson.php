<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MeterCabinetWithRelations_terrain_geoJsonMember1, MeterCabinetWithRelations_terrain_geoJsonMember2, MeterCabinetWithRelations_terrain_geoJsonMember3, MeterCabinetWithRelations_terrain_geoJsonMember4, MeterCabinetWithRelations_terrain_geoJsonMember5, MeterCabinetWithRelations_terrain_geoJsonMember6, MeterCabinetWithRelations_terrain_geoJsonMember7, MeterCabinetWithRelations_terrain_geoJsonMember8, MeterCabinetWithRelations_terrain_geoJsonMember9
*/
class MeterCabinetWithRelations_terrain_geoJson implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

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
     * @var MeterCabinetWithRelations_terrain_geoJsonMember5|null $meterCabinetWithRelations_terrain_geoJsonMember5 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember5
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember5 $meterCabinetWithRelations_terrain_geoJsonMember5 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember6|null $meterCabinetWithRelations_terrain_geoJsonMember6 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember6
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember6 $meterCabinetWithRelations_terrain_geoJsonMember6 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember7|null $meterCabinetWithRelations_terrain_geoJsonMember7 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember7
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember7 $meterCabinetWithRelations_terrain_geoJsonMember7 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember8|null $meterCabinetWithRelations_terrain_geoJsonMember8 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember8
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember8 $meterCabinetWithRelations_terrain_geoJsonMember8 = null;
    
    /**
     * @var MeterCabinetWithRelations_terrain_geoJsonMember9|null $meterCabinetWithRelations_terrain_geoJsonMember9 Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9
    */
    private ?MeterCabinetWithRelations_terrain_geoJsonMember9 $meterCabinetWithRelations_terrain_geoJsonMember9 = null;
    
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
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember5(new MeterCabinetWithRelations_terrain_geoJsonMember5());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember6(new MeterCabinetWithRelations_terrain_geoJsonMember6());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember7(new MeterCabinetWithRelations_terrain_geoJsonMember7());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember8(new MeterCabinetWithRelations_terrain_geoJsonMember8());
        $result->setMeterCabinetWithRelationsTerrainGeoJsonMember9(new MeterCabinetWithRelations_terrain_geoJsonMember9());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMeterCabinetWithRelationsTerrainGeoJsonMember1() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember2() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember3() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember4() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember5() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember6() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember7() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember8() !== null || $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMeterCabinetWithRelationsTerrainGeoJsonMember1(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember2(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember3(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember4(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember5(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember6(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember7(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember8(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9());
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
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember5 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember5
     * @return MeterCabinetWithRelations_terrain_geoJsonMember5|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember5(): ?MeterCabinetWithRelations_terrain_geoJsonMember5 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember5;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember6 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember6
     * @return MeterCabinetWithRelations_terrain_geoJsonMember6|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember6(): ?MeterCabinetWithRelations_terrain_geoJsonMember6 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember6;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember7 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember7
     * @return MeterCabinetWithRelations_terrain_geoJsonMember7|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember7(): ?MeterCabinetWithRelations_terrain_geoJsonMember7 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember7;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember8 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember8
     * @return MeterCabinetWithRelations_terrain_geoJsonMember8|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember8(): ?MeterCabinetWithRelations_terrain_geoJsonMember8 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember8;
    }

    /**
     * Gets the MeterCabinetWithRelations_terrain_geoJsonMember9 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9
     * @return MeterCabinetWithRelations_terrain_geoJsonMember9|null
    */
    public function getMeterCabinetWithRelationsTerrainGeoJsonMember9(): ?MeterCabinetWithRelations_terrain_geoJsonMember9 {
        return $this->meterCabinetWithRelations_terrain_geoJsonMember9;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMeterCabinetWithRelationsTerrainGeoJsonMember1(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember2(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember3(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember4(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember5(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember6(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember7(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember8(), $this->getMeterCabinetWithRelationsTerrainGeoJsonMember9());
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

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember5 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember5
     * @param MeterCabinetWithRelations_terrain_geoJsonMember5|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember5 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember5(?MeterCabinetWithRelations_terrain_geoJsonMember5 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember5 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember6 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember6
     * @param MeterCabinetWithRelations_terrain_geoJsonMember6|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember6 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember6(?MeterCabinetWithRelations_terrain_geoJsonMember6 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember6 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember7 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember7
     * @param MeterCabinetWithRelations_terrain_geoJsonMember7|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember7 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember7(?MeterCabinetWithRelations_terrain_geoJsonMember7 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember7 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember8 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember8
     * @param MeterCabinetWithRelations_terrain_geoJsonMember8|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember8 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember8(?MeterCabinetWithRelations_terrain_geoJsonMember8 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember8 = $value;
    }

    /**
     * Sets the MeterCabinetWithRelations_terrain_geoJsonMember9 property value. Composed type representation for type MeterCabinetWithRelations_terrain_geoJsonMember9
     * @param MeterCabinetWithRelations_terrain_geoJsonMember9|null $value Value to set for the MeterCabinetWithRelations_terrain_geoJsonMember9 property.
    */
    public function setMeterCabinetWithRelationsTerrainGeoJsonMember9(?MeterCabinetWithRelations_terrain_geoJsonMember9 $value): void {
        $this->meterCabinetWithRelations_terrain_geoJsonMember9 = $value;
    }

}
