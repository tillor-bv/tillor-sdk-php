<?php

namespace Tillor\Generated\Orgs\Item\MeterCabinets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MeterCabinetsPutRequestBody_terrainIdMember1, string
*/
class MeterCabinetsPutRequestBody_terrainId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MeterCabinetsPutRequestBody_terrainIdMember1|null $meterCabinetsPutRequestBody_terrainIdMember1 Composed type representation for type MeterCabinetsPutRequestBody_terrainIdMember1
    */
    private ?MeterCabinetsPutRequestBody_terrainIdMember1 $meterCabinetsPutRequestBody_terrainIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterCabinetsPutRequestBody_terrainId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterCabinetsPutRequestBody_terrainId {
        $result = new MeterCabinetsPutRequestBody_terrainId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setMeterCabinetsPutRequestBodyTerrainIdMember1(new MeterCabinetsPutRequestBody_terrainIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMeterCabinetsPutRequestBodyTerrainIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMeterCabinetsPutRequestBodyTerrainIdMember1());
        }
        return [];
    }

    /**
     * Gets the MeterCabinetsPutRequestBody_terrainIdMember1 property value. Composed type representation for type MeterCabinetsPutRequestBody_terrainIdMember1
     * @return MeterCabinetsPutRequestBody_terrainIdMember1|null
    */
    public function getMeterCabinetsPutRequestBodyTerrainIdMember1(): ?MeterCabinetsPutRequestBody_terrainIdMember1 {
        return $this->meterCabinetsPutRequestBody_terrainIdMember1;
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getMeterCabinetsPutRequestBodyTerrainIdMember1());
        }
    }

    /**
     * Sets the MeterCabinetsPutRequestBody_terrainIdMember1 property value. Composed type representation for type MeterCabinetsPutRequestBody_terrainIdMember1
     * @param MeterCabinetsPutRequestBody_terrainIdMember1|null $value Value to set for the MeterCabinetsPutRequestBody_terrainIdMember1 property.
    */
    public function setMeterCabinetsPutRequestBodyTerrainIdMember1(?MeterCabinetsPutRequestBody_terrainIdMember1 $value): void {
        $this->meterCabinetsPutRequestBody_terrainIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
