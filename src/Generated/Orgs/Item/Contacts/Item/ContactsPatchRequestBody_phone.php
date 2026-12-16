<?php

namespace Tillor\Generated\Orgs\Item\Contacts\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPatchRequestBody_phoneMember1, string
*/
class ContactsPatchRequestBody_phone implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPatchRequestBody_phoneMember1|null $contactsPatchRequestBody_phoneMember1 Composed type representation for type ContactsPatchRequestBody_phoneMember1
    */
    private ?ContactsPatchRequestBody_phoneMember1 $contactsPatchRequestBody_phoneMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPatchRequestBody_phone
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPatchRequestBody_phone {
        $result = new ContactsPatchRequestBody_phone();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactsPatchRequestBodyPhoneMember1(new ContactsPatchRequestBody_phoneMember1());
        }
        return $result;
    }

    /**
     * Gets the ContactsPatchRequestBody_phoneMember1 property value. Composed type representation for type ContactsPatchRequestBody_phoneMember1
     * @return ContactsPatchRequestBody_phoneMember1|null
    */
    public function getContactsPatchRequestBodyPhoneMember1(): ?ContactsPatchRequestBody_phoneMember1 {
        return $this->contactsPatchRequestBody_phoneMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactsPatchRequestBodyPhoneMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPatchRequestBodyPhoneMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPatchRequestBodyPhoneMember1());
        }
    }

    /**
     * Sets the ContactsPatchRequestBody_phoneMember1 property value. Composed type representation for type ContactsPatchRequestBody_phoneMember1
     * @param ContactsPatchRequestBody_phoneMember1|null $value Value to set for the ContactsPatchRequestBody_phoneMember1 property.
    */
    public function setContactsPatchRequestBodyPhoneMember1(?ContactsPatchRequestBody_phoneMember1 $value): void {
        $this->contactsPatchRequestBody_phoneMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
