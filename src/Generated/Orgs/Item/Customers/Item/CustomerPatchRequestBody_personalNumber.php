<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomerPatchRequestBody_personalNumberMember1, string
*/
class CustomerPatchRequestBody_personalNumber implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CustomerPatchRequestBody_personalNumberMember1|null $customerPatchRequestBody_personalNumberMember1 Composed type representation for type CustomerPatchRequestBody_personalNumberMember1
    */
    private ?CustomerPatchRequestBody_personalNumberMember1 $customerPatchRequestBody_personalNumberMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody_personalNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody_personalNumber {
        $result = new CustomerPatchRequestBody_personalNumber();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCustomerPatchRequestBodyPersonalNumberMember1(new CustomerPatchRequestBody_personalNumberMember1());
        }
        return $result;
    }

    /**
     * Gets the CustomerPatchRequestBody_personalNumberMember1 property value. Composed type representation for type CustomerPatchRequestBody_personalNumberMember1
     * @return CustomerPatchRequestBody_personalNumberMember1|null
    */
    public function getCustomerPatchRequestBodyPersonalNumberMember1(): ?CustomerPatchRequestBody_personalNumberMember1 {
        return $this->customerPatchRequestBody_personalNumberMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomerPatchRequestBodyPersonalNumberMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomerPatchRequestBodyPersonalNumberMember1());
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
            $writer->writeObjectValue(null, $this->getCustomerPatchRequestBodyPersonalNumberMember1());
        }
    }

    /**
     * Sets the CustomerPatchRequestBody_personalNumberMember1 property value. Composed type representation for type CustomerPatchRequestBody_personalNumberMember1
     * @param CustomerPatchRequestBody_personalNumberMember1|null $value Value to set for the CustomerPatchRequestBody_personalNumberMember1 property.
    */
    public function setCustomerPatchRequestBodyPersonalNumberMember1(?CustomerPatchRequestBody_personalNumberMember1 $value): void {
        $this->customerPatchRequestBody_personalNumberMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
