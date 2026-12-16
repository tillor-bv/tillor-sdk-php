<?php

namespace Tillor\Generated\Orgs\Item\Contacts\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPatchRequestBody_countryMember1, string
*/
class ContactsPatchRequestBody_country implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPatchRequestBody_countryMember1|null $contactsPatchRequestBody_countryMember1 Composed type representation for type ContactsPatchRequestBody_countryMember1
    */
    private ?ContactsPatchRequestBody_countryMember1 $contactsPatchRequestBody_countryMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPatchRequestBody_country
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPatchRequestBody_country {
        $result = new ContactsPatchRequestBody_country();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactsPatchRequestBodyCountryMember1(new ContactsPatchRequestBody_countryMember1());
        }
        return $result;
    }

    /**
     * Gets the ContactsPatchRequestBody_countryMember1 property value. Composed type representation for type ContactsPatchRequestBody_countryMember1
     * @return ContactsPatchRequestBody_countryMember1|null
    */
    public function getContactsPatchRequestBodyCountryMember1(): ?ContactsPatchRequestBody_countryMember1 {
        return $this->contactsPatchRequestBody_countryMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactsPatchRequestBodyCountryMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPatchRequestBodyCountryMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPatchRequestBodyCountryMember1());
        }
    }

    /**
     * Sets the ContactsPatchRequestBody_countryMember1 property value. Composed type representation for type ContactsPatchRequestBody_countryMember1
     * @param ContactsPatchRequestBody_countryMember1|null $value Value to set for the ContactsPatchRequestBody_countryMember1 property.
    */
    public function setContactsPatchRequestBodyCountryMember1(?ContactsPatchRequestBody_countryMember1 $value): void {
        $this->contactsPatchRequestBody_countryMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
