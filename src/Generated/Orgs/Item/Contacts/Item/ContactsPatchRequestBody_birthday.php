<?php

namespace Tillor\Generated\Orgs\Item\Contacts\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPatchRequestBody_birthdayMember1, DateTime
*/
class ContactsPatchRequestBody_birthday implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPatchRequestBody_birthdayMember1|null $contactsPatchRequestBody_birthdayMember1 Composed type representation for type ContactsPatchRequestBody_birthdayMember1
    */
    private ?ContactsPatchRequestBody_birthdayMember1 $contactsPatchRequestBody_birthdayMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPatchRequestBody_birthday
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPatchRequestBody_birthday {
        $result = new ContactsPatchRequestBody_birthday();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setContactsPatchRequestBodyBirthdayMember1(new ContactsPatchRequestBody_birthdayMember1());
        }
        return $result;
    }

    /**
     * Gets the ContactsPatchRequestBody_birthdayMember1 property value. Composed type representation for type ContactsPatchRequestBody_birthdayMember1
     * @return ContactsPatchRequestBody_birthdayMember1|null
    */
    public function getContactsPatchRequestBodyBirthdayMember1(): ?ContactsPatchRequestBody_birthdayMember1 {
        return $this->contactsPatchRequestBody_birthdayMember1;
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
        if ($this->getContactsPatchRequestBodyBirthdayMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPatchRequestBodyBirthdayMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPatchRequestBodyBirthdayMember1());
        }
    }

    /**
     * Sets the ContactsPatchRequestBody_birthdayMember1 property value. Composed type representation for type ContactsPatchRequestBody_birthdayMember1
     * @param ContactsPatchRequestBody_birthdayMember1|null $value Value to set for the ContactsPatchRequestBody_birthdayMember1 property.
    */
    public function setContactsPatchRequestBodyBirthdayMember1(?ContactsPatchRequestBody_birthdayMember1 $value): void {
        $this->contactsPatchRequestBody_birthdayMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
