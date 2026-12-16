<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomerPatchRequestBody_stateMember1, string
*/
class CustomerPatchRequestBody_state implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CustomerPatchRequestBody_stateMember1|null $customerPatchRequestBody_stateMember1 Composed type representation for type CustomerPatchRequestBody_stateMember1
    */
    private ?CustomerPatchRequestBody_stateMember1 $customerPatchRequestBody_stateMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody_state
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody_state {
        $result = new CustomerPatchRequestBody_state();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCustomerPatchRequestBodyStateMember1(new CustomerPatchRequestBody_stateMember1());
        }
        return $result;
    }

    /**
     * Gets the CustomerPatchRequestBody_stateMember1 property value. Composed type representation for type CustomerPatchRequestBody_stateMember1
     * @return CustomerPatchRequestBody_stateMember1|null
    */
    public function getCustomerPatchRequestBodyStateMember1(): ?CustomerPatchRequestBody_stateMember1 {
        return $this->customerPatchRequestBody_stateMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomerPatchRequestBodyStateMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomerPatchRequestBodyStateMember1());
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
            $writer->writeObjectValue(null, $this->getCustomerPatchRequestBodyStateMember1());
        }
    }

    /**
     * Sets the CustomerPatchRequestBody_stateMember1 property value. Composed type representation for type CustomerPatchRequestBody_stateMember1
     * @param CustomerPatchRequestBody_stateMember1|null $value Value to set for the CustomerPatchRequestBody_stateMember1 property.
    */
    public function setCustomerPatchRequestBodyStateMember1(?CustomerPatchRequestBody_stateMember1 $value): void {
        $this->customerPatchRequestBody_stateMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
