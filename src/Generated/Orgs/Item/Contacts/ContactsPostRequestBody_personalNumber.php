<?php

namespace Tillor\Generated\Orgs\Item\Contacts;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPostRequestBody_personalNumberMember1, string
*/
class ContactsPostRequestBody_personalNumber implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPostRequestBody_personalNumberMember1|null $contactsPostRequestBody_personalNumberMember1 Composed type representation for type ContactsPostRequestBody_personalNumberMember1
    */
    private ?ContactsPostRequestBody_personalNumberMember1 $contactsPostRequestBody_personalNumberMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPostRequestBody_personalNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPostRequestBody_personalNumber {
        $result = new ContactsPostRequestBody_personalNumber();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactsPostRequestBodyPersonalNumberMember1(new ContactsPostRequestBody_personalNumberMember1());
        }
        return $result;
    }

    /**
     * Gets the contactsPostRequestBody_personalNumberMember1 property value. Composed type representation for type ContactsPostRequestBody_personalNumberMember1
     * @return ContactsPostRequestBody_personalNumberMember1|null
    */
    public function getContactsPostRequestBodyPersonalNumberMember1(): ?ContactsPostRequestBody_personalNumberMember1 {
        return $this->contactsPostRequestBody_personalNumberMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactsPostRequestBodyPersonalNumberMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPostRequestBodyPersonalNumberMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPostRequestBodyPersonalNumberMember1());
        }
    }

    /**
     * Sets the contactsPostRequestBody_personalNumberMember1 property value. Composed type representation for type ContactsPostRequestBody_personalNumberMember1
     * @param ContactsPostRequestBody_personalNumberMember1|null $value Value to set for the contactsPostRequestBody_personalNumberMember1 property.
    */
    public function setContactsPostRequestBodyPersonalNumberMember1(?ContactsPostRequestBody_personalNumberMember1 $value): void {
        $this->contactsPostRequestBody_personalNumberMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
