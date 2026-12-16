<?php

namespace Tillor\Generated\Orgs\Item\MeterCabinets;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MeterCabinetsPostRequestBody_descriptionMember1, string
*/
class MeterCabinetsPostRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MeterCabinetsPostRequestBody_descriptionMember1|null $meterCabinetsPostRequestBody_descriptionMember1 Composed type representation for type MeterCabinetsPostRequestBody_descriptionMember1
    */
    private ?MeterCabinetsPostRequestBody_descriptionMember1 $meterCabinetsPostRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeterCabinetsPostRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeterCabinetsPostRequestBody_description {
        $result = new MeterCabinetsPostRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setMeterCabinetsPostRequestBodyDescriptionMember1(new MeterCabinetsPostRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMeterCabinetsPostRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMeterCabinetsPostRequestBodyDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the meterCabinetsPostRequestBody_descriptionMember1 property value. Composed type representation for type MeterCabinetsPostRequestBody_descriptionMember1
     * @return MeterCabinetsPostRequestBody_descriptionMember1|null
    */
    public function getMeterCabinetsPostRequestBodyDescriptionMember1(): ?MeterCabinetsPostRequestBody_descriptionMember1 {
        return $this->meterCabinetsPostRequestBody_descriptionMember1;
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
            $writer->writeObjectValue(null, $this->getMeterCabinetsPostRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the meterCabinetsPostRequestBody_descriptionMember1 property value. Composed type representation for type MeterCabinetsPostRequestBody_descriptionMember1
     * @param MeterCabinetsPostRequestBody_descriptionMember1|null $value Value to set for the meterCabinetsPostRequestBody_descriptionMember1 property.
    */
    public function setMeterCabinetsPostRequestBodyDescriptionMember1(?MeterCabinetsPostRequestBody_descriptionMember1 $value): void {
        $this->meterCabinetsPostRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
