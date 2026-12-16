<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomerPatchRequestBody_birthdayMember1, DateTime
*/
class CustomerPatchRequestBody_birthday implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CustomerPatchRequestBody_birthdayMember1|null $customerPatchRequestBody_birthdayMember1 Composed type representation for type CustomerPatchRequestBody_birthdayMember1
    */
    private ?CustomerPatchRequestBody_birthdayMember1 $customerPatchRequestBody_birthdayMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody_birthday
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody_birthday {
        $result = new CustomerPatchRequestBody_birthday();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setCustomerPatchRequestBodyBirthdayMember1(new CustomerPatchRequestBody_birthdayMember1());
        }
        return $result;
    }

    /**
     * Gets the CustomerPatchRequestBody_birthdayMember1 property value. Composed type representation for type CustomerPatchRequestBody_birthdayMember1
     * @return CustomerPatchRequestBody_birthdayMember1|null
    */
    public function getCustomerPatchRequestBodyBirthdayMember1(): ?CustomerPatchRequestBody_birthdayMember1 {
        return $this->customerPatchRequestBody_birthdayMember1;
    }

    /**
     * Gets the DateTimeOffset property value. Composed type representation for type DateTime
     * @return DateTime|null
    */
    public function getDateTimeOffset(): ?DateTime {
        return $this->dateTimeOffset;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomerPatchRequestBodyBirthdayMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomerPatchRequestBodyBirthdayMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getCustomerPatchRequestBodyBirthdayMember1());
        }
    }

    /**
     * Sets the CustomerPatchRequestBody_birthdayMember1 property value. Composed type representation for type CustomerPatchRequestBody_birthdayMember1
     * @param CustomerPatchRequestBody_birthdayMember1|null $value Value to set for the CustomerPatchRequestBody_birthdayMember1 property.
    */
    public function setCustomerPatchRequestBodyBirthdayMember1(?CustomerPatchRequestBody_birthdayMember1 $value): void {
        $this->customerPatchRequestBody_birthdayMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
