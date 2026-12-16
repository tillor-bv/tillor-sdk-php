<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomerPatchRequestBody_cityMember1, string
*/
class CustomerPatchRequestBody_city implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CustomerPatchRequestBody_cityMember1|null $customerPatchRequestBody_cityMember1 Composed type representation for type CustomerPatchRequestBody_cityMember1
    */
    private ?CustomerPatchRequestBody_cityMember1 $customerPatchRequestBody_cityMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody_city
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody_city {
        $result = new CustomerPatchRequestBody_city();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCustomerPatchRequestBodyCityMember1(new CustomerPatchRequestBody_cityMember1());
        }
        return $result;
    }

    /**
     * Gets the CustomerPatchRequestBody_cityMember1 property value. Composed type representation for type CustomerPatchRequestBody_cityMember1
     * @return CustomerPatchRequestBody_cityMember1|null
    */
    public function getCustomerPatchRequestBodyCityMember1(): ?CustomerPatchRequestBody_cityMember1 {
        return $this->customerPatchRequestBody_cityMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomerPatchRequestBodyCityMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomerPatchRequestBodyCityMember1());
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
            $writer->writeObjectValue(null, $this->getCustomerPatchRequestBodyCityMember1());
        }
    }

    /**
     * Sets the CustomerPatchRequestBody_cityMember1 property value. Composed type representation for type CustomerPatchRequestBody_cityMember1
     * @param CustomerPatchRequestBody_cityMember1|null $value Value to set for the CustomerPatchRequestBody_cityMember1 property.
    */
    public function setCustomerPatchRequestBodyCityMember1(?CustomerPatchRequestBody_cityMember1 $value): void {
        $this->customerPatchRequestBody_cityMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
