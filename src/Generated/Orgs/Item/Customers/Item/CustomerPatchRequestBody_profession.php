<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomerPatchRequestBody_professionMember1, string
*/
class CustomerPatchRequestBody_profession implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CustomerPatchRequestBody_professionMember1|null $customerPatchRequestBody_professionMember1 Composed type representation for type CustomerPatchRequestBody_professionMember1
    */
    private ?CustomerPatchRequestBody_professionMember1 $customerPatchRequestBody_professionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody_profession
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody_profession {
        $result = new CustomerPatchRequestBody_profession();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCustomerPatchRequestBodyProfessionMember1(new CustomerPatchRequestBody_professionMember1());
        }
        return $result;
    }

    /**
     * Gets the CustomerPatchRequestBody_professionMember1 property value. Composed type representation for type CustomerPatchRequestBody_professionMember1
     * @return CustomerPatchRequestBody_professionMember1|null
    */
    public function getCustomerPatchRequestBodyProfessionMember1(): ?CustomerPatchRequestBody_professionMember1 {
        return $this->customerPatchRequestBody_professionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomerPatchRequestBodyProfessionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomerPatchRequestBodyProfessionMember1());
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
            $writer->writeObjectValue(null, $this->getCustomerPatchRequestBodyProfessionMember1());
        }
    }

    /**
     * Sets the CustomerPatchRequestBody_professionMember1 property value. Composed type representation for type CustomerPatchRequestBody_professionMember1
     * @param CustomerPatchRequestBody_professionMember1|null $value Value to set for the CustomerPatchRequestBody_professionMember1 property.
    */
    public function setCustomerPatchRequestBodyProfessionMember1(?CustomerPatchRequestBody_professionMember1 $value): void {
        $this->customerPatchRequestBody_professionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
