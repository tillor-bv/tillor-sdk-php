<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, ThermostatsPatchRequestBody_terrainIdMember1
*/
class ThermostatsPatchRequestBody_terrainId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var ThermostatsPatchRequestBody_terrainIdMember1|null $thermostatsPatchRequestBody_terrainIdMember1 Composed type representation for type ThermostatsPatchRequestBody_terrainIdMember1
    */
    private ?ThermostatsPatchRequestBody_terrainIdMember1 $thermostatsPatchRequestBody_terrainIdMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ThermostatsPatchRequestBody_terrainId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ThermostatsPatchRequestBody_terrainId {
        $result = new ThermostatsPatchRequestBody_terrainId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setThermostatsPatchRequestBodyTerrainIdMember1(new ThermostatsPatchRequestBody_terrainIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getThermostatsPatchRequestBodyTerrainIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getThermostatsPatchRequestBodyTerrainIdMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Gets the ThermostatsPatchRequestBody_terrainIdMember1 property value. Composed type representation for type ThermostatsPatchRequestBody_terrainIdMember1
     * @return ThermostatsPatchRequestBody_terrainIdMember1|null
    */
    public function getThermostatsPatchRequestBodyTerrainIdMember1(): ?ThermostatsPatchRequestBody_terrainIdMember1 {
        return $this->thermostatsPatchRequestBody_terrainIdMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getThermostatsPatchRequestBodyTerrainIdMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the ThermostatsPatchRequestBody_terrainIdMember1 property value. Composed type representation for type ThermostatsPatchRequestBody_terrainIdMember1
     * @param ThermostatsPatchRequestBody_terrainIdMember1|null $value Value to set for the ThermostatsPatchRequestBody_terrainIdMember1 property.
    */
    public function setThermostatsPatchRequestBodyTerrainIdMember1(?ThermostatsPatchRequestBody_terrainIdMember1 $value): void {
        $this->thermostatsPatchRequestBody_terrainIdMember1 = $value;
    }

}
