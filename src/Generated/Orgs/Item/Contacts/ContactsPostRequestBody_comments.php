<?php

namespace Tillor\Generated\Orgs\Item\Contacts;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPostRequestBody_commentsMember1, string
*/
class ContactsPostRequestBody_comments implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPostRequestBody_commentsMember1|null $contactsPostRequestBody_commentsMember1 Composed type representation for type ContactsPostRequestBody_commentsMember1
    */
    private ?ContactsPostRequestBody_commentsMember1 $contactsPostRequestBody_commentsMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPostRequestBody_comments
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPostRequestBody_comments {
        $result = new ContactsPostRequestBody_comments();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactsPostRequestBodyCommentsMember1(new ContactsPostRequestBody_commentsMember1());
        }
        return $result;
    }

    /**
     * Gets the contactsPostRequestBody_commentsMember1 property value. Composed type representation for type ContactsPostRequestBody_commentsMember1
     * @return ContactsPostRequestBody_commentsMember1|null
    */
    public function getContactsPostRequestBodyCommentsMember1(): ?ContactsPostRequestBody_commentsMember1 {
        return $this->contactsPostRequestBody_commentsMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactsPostRequestBodyCommentsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPostRequestBodyCommentsMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPostRequestBodyCommentsMember1());
        }
    }

    /**
     * Sets the contactsPostRequestBody_commentsMember1 property value. Composed type representation for type ContactsPostRequestBody_commentsMember1
     * @param ContactsPostRequestBody_commentsMember1|null $value Value to set for the contactsPostRequestBody_commentsMember1 property.
    */
    public function setContactsPostRequestBodyCommentsMember1(?ContactsPostRequestBody_commentsMember1 $value): void {
        $this->contactsPostRequestBody_commentsMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
