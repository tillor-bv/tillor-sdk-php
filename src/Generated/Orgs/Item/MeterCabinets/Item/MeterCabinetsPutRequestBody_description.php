<?php

namespace Tillor\Generated\Orgs\Item\MeterCabinets\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MeterCabinetsPutRequestBody_descriptionMember1, string
*/
class MeterCabinetsPutRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MeterCabinetsPutRequestBody_descriptionMember1|null $meterCabinetsPutRequestBody_descriptionMember1 Composed type representation for type MeterCabinetsPutRequestBody_descriptionMember1
    */
    private ?MeterCabinetsPutRequestBody_descriptionMember1 $meterCabinetsPutRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterCabinetsPutRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterCabinetsPutRequestBody_description {
        $result = new MeterCabinetsPutRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setMeterCabinetsPutRequestBodyDescriptionMember1(new MeterCabinetsPutRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMeterCabinetsPutRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMeterCabinetsPutRequestBodyDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the MeterCabinetsPutRequestBody_descriptionMember1 property value. Composed type representation for type MeterCabinetsPutRequestBody_descriptionMember1
     * @return MeterCabinetsPutRequestBody_descriptionMember1|null
    */
    public function getMeterCabinetsPutRequestBodyDescriptionMember1(): ?MeterCabinetsPutRequestBody_descriptionMember1 {
        return $this->meterCabinetsPutRequestBody_descriptionMember1;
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
            $writer->writeObjectValue(null, $this->getMeterCabinetsPutRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the MeterCabinetsPutRequestBody_descriptionMember1 property value. Composed type representation for type MeterCabinetsPutRequestBody_descriptionMember1
     * @param MeterCabinetsPutRequestBody_descriptionMember1|null $value Value to set for the MeterCabinetsPutRequestBody_descriptionMember1 property.
    */
    public function setMeterCabinetsPutRequestBodyDescriptionMember1(?MeterCabinetsPutRequestBody_descriptionMember1 $value): void {
        $this->meterCabinetsPutRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
