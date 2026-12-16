<?php

namespace Tillor\Generated\Orgs\Item\Organization\Profile;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ProfileGetResponse_legalFormMember1, string
*/
class ProfileGetResponse_legalForm implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ProfileGetResponse_legalFormMember1|null $profileGetResponse_legalFormMember1 Composed type representation for type ProfileGetResponse_legalFormMember1
    */
    private ?ProfileGetResponse_legalFormMember1 $profileGetResponse_legalFormMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProfileGetResponse_legalForm
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProfileGetResponse_legalForm {
        $result = new ProfileGetResponse_legalForm();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setProfileGetResponseLegalFormMember1(new ProfileGetResponse_legalFormMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProfileGetResponseLegalFormMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProfileGetResponseLegalFormMember1());
        }
        return [];
    }

    /**
     * Gets the profileGetResponse_legalFormMember1 property value. Composed type representation for type ProfileGetResponse_legalFormMember1
     * @return ProfileGetResponse_legalFormMember1|null
    */
    public function getProfileGetResponseLegalFormMember1(): ?ProfileGetResponse_legalFormMember1 {
        return $this->profileGetResponse_legalFormMember1;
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
            $writer->writeObjectValue(null, $this->getProfileGetResponseLegalFormMember1());
        }
    }

    /**
     * Sets the profileGetResponse_legalFormMember1 property value. Composed type representation for type ProfileGetResponse_legalFormMember1
     * @param ProfileGetResponse_legalFormMember1|null $value Value to set for the profileGetResponse_legalFormMember1 property.
    */
    public function setProfileGetResponseLegalFormMember1(?ProfileGetResponse_legalFormMember1 $value): void {
        $this->profileGetResponse_legalFormMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
