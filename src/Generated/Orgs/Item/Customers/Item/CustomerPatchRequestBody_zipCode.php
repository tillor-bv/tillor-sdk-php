<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomerPatchRequestBody_zipCodeMember1, string
*/
class CustomerPatchRequestBody_zipCode implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CustomerPatchRequestBody_zipCodeMember1|null $customerPatchRequestBody_zipCodeMember1 Composed type representation for type CustomerPatchRequestBody_zipCodeMember1
    */
    private ?CustomerPatchRequestBody_zipCodeMember1 $customerPatchRequestBody_zipCodeMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody_zipCode
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody_zipCode {
        $result = new CustomerPatchRequestBody_zipCode();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCustomerPatchRequestBodyZipCodeMember1(new CustomerPatchRequestBody_zipCodeMember1());
        }
        return $result;
    }

    /**
     * Gets the CustomerPatchRequestBody_zipCodeMember1 property value. Composed type representation for type CustomerPatchRequestBody_zipCodeMember1
     * @return CustomerPatchRequestBody_zipCodeMember1|null
    */
    public function getCustomerPatchRequestBodyZipCodeMember1(): ?CustomerPatchRequestBody_zipCodeMember1 {
        return $this->customerPatchRequestBody_zipCodeMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomerPatchRequestBodyZipCodeMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomerPatchRequestBodyZipCodeMember1());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getCustomerPatchRequestBodyZipCodeMember1());
        }
    }

    /**
     * Sets the CustomerPatchRequestBody_zipCodeMember1 property value. Composed type representation for type CustomerPatchRequestBody_zipCodeMember1
     * @param CustomerPatchRequestBody_zipCodeMember1|null $value Value to set for the CustomerPatchRequestBody_zipCodeMember1 property.
    */
    public function setCustomerPatchRequestBodyZipCodeMember1(?CustomerPatchRequestBody_zipCodeMember1 $value): void {
        $this->customerPatchRequestBody_zipCodeMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
