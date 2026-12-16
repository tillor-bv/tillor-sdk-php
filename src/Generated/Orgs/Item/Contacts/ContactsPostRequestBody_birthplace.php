<?php

namespace Tillor\Generated\Orgs\Item\Contacts;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPostRequestBody_birthplaceMember1, string
*/
class ContactsPostRequestBody_birthplace implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPostRequestBody_birthplaceMember1|null $contactsPostRequestBody_birthplaceMember1 Composed type representation for type ContactsPostRequestBody_birthplaceMember1
    */
    private ?ContactsPostRequestBody_birthplaceMember1 $contactsPostRequestBody_birthplaceMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPostRequestBody_birthplace
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPostRequestBody_birthplace {
        $result = new ContactsPostRequestBody_birthplace();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactsPostRequestBodyBirthplaceMember1(new ContactsPostRequestBody_birthplaceMember1());
        }
        return $result;
    }

    /**
     * Gets the contactsPostRequestBody_birthplaceMember1 property value. Composed type representation for type ContactsPostRequestBody_birthplaceMember1
     * @return ContactsPostRequestBody_birthplaceMember1|null
    */
    public function getContactsPostRequestBodyBirthplaceMember1(): ?ContactsPostRequestBody_birthplaceMember1 {
        return $this->contactsPostRequestBody_birthplaceMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactsPostRequestBodyBirthplaceMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPostRequestBodyBirthplaceMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPostRequestBodyBirthplaceMember1());
        }
    }

    /**
     * Sets the contactsPostRequestBody_birthplaceMember1 property value. Composed type representation for type ContactsPostRequestBody_birthplaceMember1
     * @param ContactsPostRequestBody_birthplaceMember1|null $value Value to set for the contactsPostRequestBody_birthplaceMember1 property.
    */
    public function setContactsPostRequestBodyBirthplaceMember1(?ContactsPostRequestBody_birthplaceMember1 $value): void {
        $this->contactsPostRequestBody_birthplaceMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
