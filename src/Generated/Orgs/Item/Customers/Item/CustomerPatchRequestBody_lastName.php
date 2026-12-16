<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomerPatchRequestBody_lastNameMember1, string
*/
class CustomerPatchRequestBody_lastName implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CustomerPatchRequestBody_lastNameMember1|null $customerPatchRequestBody_lastNameMember1 Composed type representation for type CustomerPatchRequestBody_lastNameMember1
    */
    private ?CustomerPatchRequestBody_lastNameMember1 $customerPatchRequestBody_lastNameMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody_lastName
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody_lastName {
        $result = new CustomerPatchRequestBody_lastName();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCustomerPatchRequestBodyLastNameMember1(new CustomerPatchRequestBody_lastNameMember1());
        }
        return $result;
    }

    /**
     * Gets the CustomerPatchRequestBody_lastNameMember1 property value. Composed type representation for type CustomerPatchRequestBody_lastNameMember1
     * @return CustomerPatchRequestBody_lastNameMember1|null
    */
    public function getCustomerPatchRequestBodyLastNameMember1(): ?CustomerPatchRequestBody_lastNameMember1 {
        return $this->customerPatchRequestBody_lastNameMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomerPatchRequestBodyLastNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomerPatchRequestBodyLastNameMember1());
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
            $writer->writeObjectValue(null, $this->getCustomerPatchRequestBodyLastNameMember1());
        }
    }

    /**
     * Sets the CustomerPatchRequestBody_lastNameMember1 property value. Composed type representation for type CustomerPatchRequestBody_lastNameMember1
     * @param CustomerPatchRequestBody_lastNameMember1|null $value Value to set for the CustomerPatchRequestBody_lastNameMember1 property.
    */
    public function setCustomerPatchRequestBodyLastNameMember1(?CustomerPatchRequestBody_lastNameMember1 $value): void {
        $this->customerPatchRequestBody_lastNameMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
