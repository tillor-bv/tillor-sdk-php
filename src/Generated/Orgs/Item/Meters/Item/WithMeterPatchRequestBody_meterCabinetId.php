<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WithMeterPatchRequestBody_meterCabinetIdMember1
*/
class WithMeterPatchRequestBody_meterCabinetId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WithMeterPatchRequestBody_meterCabinetIdMember1|null $withMeterPatchRequestBody_meterCabinetIdMember1 Composed type representation for type WithMeterPatchRequestBody_meterCabinetIdMember1
    */
    private ?WithMeterPatchRequestBody_meterCabinetIdMember1 $withMeterPatchRequestBody_meterCabinetIdMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithMeterPatchRequestBody_meterCabinetId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithMeterPatchRequestBody_meterCabinetId {
        $result = new WithMeterPatchRequestBody_meterCabinetId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWithMeterPatchRequestBodyMeterCabinetIdMember1(new WithMeterPatchRequestBody_meterCabinetIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithMeterPatchRequestBodyMeterCabinetIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithMeterPatchRequestBodyMeterCabinetIdMember1());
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
     * Gets the WithMeterPatchRequestBody_meterCabinetIdMember1 property value. Composed type representation for type WithMeterPatchRequestBody_meterCabinetIdMember1
     * @return WithMeterPatchRequestBody_meterCabinetIdMember1|null
    */
    public function getWithMeterPatchRequestBodyMeterCabinetIdMember1(): ?WithMeterPatchRequestBody_meterCabinetIdMember1 {
        return $this->withMeterPatchRequestBody_meterCabinetIdMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWithMeterPatchRequestBodyMeterCabinetIdMember1());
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
     * Sets the WithMeterPatchRequestBody_meterCabinetIdMember1 property value. Composed type representation for type WithMeterPatchRequestBody_meterCabinetIdMember1
     * @param WithMeterPatchRequestBody_meterCabinetIdMember1|null $value Value to set for the WithMeterPatchRequestBody_meterCabinetIdMember1 property.
    */
    public function setWithMeterPatchRequestBodyMeterCabinetIdMember1(?WithMeterPatchRequestBody_meterCabinetIdMember1 $value): void {
        $this->withMeterPatchRequestBody_meterCabinetIdMember1 = $value;
    }

}
