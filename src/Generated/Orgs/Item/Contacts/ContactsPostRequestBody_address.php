<?php

namespace Tillor\Generated\Orgs\Item\Contacts;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPostRequestBody_addressMember1, string
*/
class ContactsPostRequestBody_address implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPostRequestBody_addressMember1|null $contactsPostRequestBody_addressMember1 Composed type representation for type ContactsPostRequestBody_addressMember1
    */
    private ?ContactsPostRequestBody_addressMember1 $contactsPostRequestBody_addressMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPostRequestBody_address
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPostRequestBody_address {
        $result = new ContactsPostRequestBody_address();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactsPostRequestBodyAddressMember1(new ContactsPostRequestBody_addressMember1());
        }
        return $result;
    }

    /**
     * Gets the contactsPostRequestBody_addressMember1 property value. Composed type representation for type ContactsPostRequestBody_addressMember1
     * @return ContactsPostRequestBody_addressMember1|null
    */
    public function getContactsPostRequestBodyAddressMember1(): ?ContactsPostRequestBody_addressMember1 {
        return $this->contactsPostRequestBody_addressMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactsPostRequestBodyAddressMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPostRequestBodyAddressMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPostRequestBodyAddressMember1());
        }
    }

    /**
     * Sets the contactsPostRequestBody_addressMember1 property value. Composed type representation for type ContactsPostRequestBody_addressMember1
     * @param ContactsPostRequestBody_addressMember1|null $value Value to set for the contactsPostRequestBody_addressMember1 property.
    */
    public function setContactsPostRequestBodyAddressMember1(?ContactsPostRequestBody_addressMember1 $value): void {
        $this->contactsPostRequestBody_addressMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
