<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomerPatchRequestBody_phoneMember1, string
*/
class CustomerPatchRequestBody_phone implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CustomerPatchRequestBody_phoneMember1|null $customerPatchRequestBody_phoneMember1 Composed type representation for type CustomerPatchRequestBody_phoneMember1
    */
    private ?CustomerPatchRequestBody_phoneMember1 $customerPatchRequestBody_phoneMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody_phone
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody_phone {
        $result = new CustomerPatchRequestBody_phone();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCustomerPatchRequestBodyPhoneMember1(new CustomerPatchRequestBody_phoneMember1());
        }
        return $result;
    }

    /**
     * Gets the CustomerPatchRequestBody_phoneMember1 property value. Composed type representation for type CustomerPatchRequestBody_phoneMember1
     * @return CustomerPatchRequestBody_phoneMember1|null
    */
    public function getCustomerPatchRequestBodyPhoneMember1(): ?CustomerPatchRequestBody_phoneMember1 {
        return $this->customerPatchRequestBody_phoneMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomerPatchRequestBodyPhoneMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomerPatchRequestBodyPhoneMember1());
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
            $writer->writeObjectValue(null, $this->getCustomerPatchRequestBodyPhoneMember1());
        }
    }

    /**
     * Sets the CustomerPatchRequestBody_phoneMember1 property value. Composed type representation for type CustomerPatchRequestBody_phoneMember1
     * @param CustomerPatchRequestBody_phoneMember1|null $value Value to set for the CustomerPatchRequestBody_phoneMember1 property.
    */
    public function setCustomerPatchRequestBodyPhoneMember1(?CustomerPatchRequestBody_phoneMember1 $value): void {
        $this->customerPatchRequestBody_phoneMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
