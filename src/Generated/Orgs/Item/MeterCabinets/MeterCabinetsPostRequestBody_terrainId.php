<?php

namespace Tillor\Generated\Orgs\Item\MeterCabinets;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MeterCabinetsPostRequestBody_terrainIdMember1, string
*/
class MeterCabinetsPostRequestBody_terrainId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MeterCabinetsPostRequestBody_terrainIdMember1|null $meterCabinetsPostRequestBody_terrainIdMember1 Composed type representation for type MeterCabinetsPostRequestBody_terrainIdMember1
    */
    private ?MeterCabinetsPostRequestBody_terrainIdMember1 $meterCabinetsPostRequestBody_terrainIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterCabinetsPostRequestBody_terrainId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterCabinetsPostRequestBody_terrainId {
        $result = new MeterCabinetsPostRequestBody_terrainId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setMeterCabinetsPostRequestBodyTerrainIdMember1(new MeterCabinetsPostRequestBody_terrainIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMeterCabinetsPostRequestBodyTerrainIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMeterCabinetsPostRequestBodyTerrainIdMember1());
        }
        return [];
    }

    /**
     * Gets the meterCabinetsPostRequestBody_terrainIdMember1 property value. Composed type representation for type MeterCabinetsPostRequestBody_terrainIdMember1
     * @return MeterCabinetsPostRequestBody_terrainIdMember1|null
    */
    public function getMeterCabinetsPostRequestBodyTerrainIdMember1(): ?MeterCabinetsPostRequestBody_terrainIdMember1 {
        return $this->meterCabinetsPostRequestBody_terrainIdMember1;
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
            $writer->writeObjectValue(null, $this->getMeterCabinetsPostRequestBodyTerrainIdMember1());
        }
    }

    /**
     * Sets the meterCabinetsPostRequestBody_terrainIdMember1 property value. Composed type representation for type MeterCabinetsPostRequestBody_terrainIdMember1
     * @param MeterCabinetsPostRequestBody_terrainIdMember1|null $value Value to set for the meterCabinetsPostRequestBody_terrainIdMember1 property.
    */
    public function setMeterCabinetsPostRequestBodyTerrainIdMember1(?MeterCabinetsPostRequestBody_terrainIdMember1 $value): void {
        $this->meterCabinetsPostRequestBody_terrainIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
