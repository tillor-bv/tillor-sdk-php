<?php

namespace Tillor\Generated\Orgs\Item\Contacts;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPostRequestBody_phoneMember1, string
*/
class ContactsPostRequestBody_phone implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPostRequestBody_phoneMember1|null $contactsPostRequestBody_phoneMember1 Composed type representation for type ContactsPostRequestBody_phoneMember1
    */
    private ?ContactsPostRequestBody_phoneMember1 $contactsPostRequestBody_phoneMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPostRequestBody_phone
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPostRequestBody_phone {
        $result = new ContactsPostRequestBody_phone();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactsPostRequestBodyPhoneMember1(new ContactsPostRequestBody_phoneMember1());
        }
        return $result;
    }

    /**
     * Gets the contactsPostRequestBody_phoneMember1 property value. Composed type representation for type ContactsPostRequestBody_phoneMember1
     * @return ContactsPostRequestBody_phoneMember1|null
    */
    public function getContactsPostRequestBodyPhoneMember1(): ?ContactsPostRequestBody_phoneMember1 {
        return $this->contactsPostRequestBody_phoneMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactsPostRequestBodyPhoneMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPostRequestBodyPhoneMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPostRequestBodyPhoneMember1());
        }
    }

    /**
     * Sets the contactsPostRequestBody_phoneMember1 property value. Composed type representation for type ContactsPostRequestBody_phoneMember1
     * @param ContactsPostRequestBody_phoneMember1|null $value Value to set for the contactsPostRequestBody_phoneMember1 property.
    */
    public function setContactsPostRequestBodyPhoneMember1(?ContactsPostRequestBody_phoneMember1 $value): void {
        $this->contactsPostRequestBody_phoneMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
