<?php

namespace Tillor\Generated\Orgs\Item\Contacts\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ContactsPatchRequestBody_relationMember1, string
*/
class ContactsPatchRequestBody_relation implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ContactsPatchRequestBody_relationMember1|null $contactsPatchRequestBody_relationMember1 Composed type representation for type ContactsPatchRequestBody_relationMember1
    */
    private ?ContactsPatchRequestBody_relationMember1 $contactsPatchRequestBody_relationMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPatchRequestBody_relation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPatchRequestBody_relation {
        $result = new ContactsPatchRequestBody_relation();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactsPatchRequestBodyRelationMember1(new ContactsPatchRequestBody_relationMember1());
        }
        return $result;
    }

    /**
     * Gets the ContactsPatchRequestBody_relationMember1 property value. Composed type representation for type ContactsPatchRequestBody_relationMember1
     * @return ContactsPatchRequestBody_relationMember1|null
    */
    public function getContactsPatchRequestBodyRelationMember1(): ?ContactsPatchRequestBody_relationMember1 {
        return $this->contactsPatchRequestBody_relationMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactsPatchRequestBodyRelationMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactsPatchRequestBodyRelationMember1());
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
            $writer->writeObjectValue(null, $this->getContactsPatchRequestBodyRelationMember1());
        }
    }

    /**
     * Sets the ContactsPatchRequestBody_relationMember1 property value. Composed type representation for type ContactsPatchRequestBody_relationMember1
     * @param ContactsPatchRequestBody_relationMember1|null $value Value to set for the ContactsPatchRequestBody_relationMember1 property.
    */
    public function setContactsPatchRequestBodyRelationMember1(?ContactsPatchRequestBody_relationMember1 $value): void {
        $this->contactsPatchRequestBody_relationMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
