<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomerPatchRequestBody_addressMember1, string
*/
class CustomerPatchRequestBody_address implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CustomerPatchRequestBody_addressMember1|null $customerPatchRequestBody_addressMember1 Composed type representation for type CustomerPatchRequestBody_addressMember1
    */
    private ?CustomerPatchRequestBody_addressMember1 $customerPatchRequestBody_addressMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody_address
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody_address {
        $result = new CustomerPatchRequestBody_address();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCustomerPatchRequestBodyAddressMember1(new CustomerPatchRequestBody_addressMember1());
        }
        return $result;
    }

    /**
     * Gets the CustomerPatchRequestBody_addressMember1 property value. Composed type representation for type CustomerPatchRequestBody_addressMember1
     * @return CustomerPatchRequestBody_addressMember1|null
    */
    public function getCustomerPatchRequestBodyAddressMember1(): ?CustomerPatchRequestBody_addressMember1 {
        return $this->customerPatchRequestBody_addressMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomerPatchRequestBodyAddressMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomerPatchRequestBodyAddressMember1());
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
            $writer->writeObjectValue(null, $this->getCustomerPatchRequestBodyAddressMember1());
        }
    }

    /**
     * Sets the CustomerPatchRequestBody_addressMember1 property value. Composed type representation for type CustomerPatchRequestBody_addressMember1
     * @param CustomerPatchRequestBody_addressMember1|null $value Value to set for the CustomerPatchRequestBody_addressMember1 property.
    */
    public function setCustomerPatchRequestBodyAddressMember1(?CustomerPatchRequestBody_addressMember1 $value): void {
        $this->customerPatchRequestBody_addressMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
