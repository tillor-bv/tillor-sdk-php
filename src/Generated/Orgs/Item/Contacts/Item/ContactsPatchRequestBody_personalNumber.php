<?php

namespace Tillor\Generated\Orgs\Item\Contacts\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPatchRequestBody_personalNumberMember1, string
*/
class ContactsPatchRequestBody_personalNumber implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPatchRequestBody_personalNumberMember1|null $contactsPatchRequestBody_personalNumberMember1 Composed type representation for type ContactsPatchRequestBody_personalNumberMember1
    */
    private ?ContactsPatchRequestBody_personalNumberMember1 $contactsPatchRequestBody_personalNumberMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPatchRequestBody_personalNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPatchRequestBody_personalNumber {
        $result = new ContactsPatchRequestBody_personalNumber();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactsPatchRequestBodyPersonalNumberMember1(new ContactsPatchRequestBody_personalNumberMember1());
        }
        return $result;
    }

    /**
     * Gets the ContactsPatchRequestBody_personalNumberMember1 property value. Composed type representation for type ContactsPatchRequestBody_personalNumberMember1
     * @return ContactsPatchRequestBody_personalNumberMember1|null
    */
    public function getContactsPatchRequestBodyPersonalNumberMember1(): ?ContactsPatchRequestBody_personalNumberMember1 {
        return $this->contactsPatchRequestBody_personalNumberMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactsPatchRequestBodyPersonalNumberMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPatchRequestBodyPersonalNumberMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPatchRequestBodyPersonalNumberMember1());
        }
    }

    /**
     * Sets the ContactsPatchRequestBody_personalNumberMember1 property value. Composed type representation for type ContactsPatchRequestBody_personalNumberMember1
     * @param ContactsPatchRequestBody_personalNumberMember1|null $value Value to set for the ContactsPatchRequestBody_personalNumberMember1 property.
    */
    public function setContactsPatchRequestBodyPersonalNumberMember1(?ContactsPatchRequestBody_personalNumberMember1 $value): void {
        $this->contactsPatchRequestBody_personalNumberMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
