<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\RegisterProvision;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes RegisterProvisionPostResponse_tag_displayNameMember1, string
*/
class RegisterProvisionPostResponse_tag_displayName implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var RegisterProvisionPostResponse_tag_displayNameMember1|null $registerProvisionPostResponse_tag_displayNameMember1 Composed type representation for type RegisterProvisionPostResponse_tag_displayNameMember1
    */
    private ?RegisterProvisionPostResponse_tag_displayNameMember1 $registerProvisionPostResponse_tag_displayNameMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RegisterProvisionPostResponse_tag_displayName
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RegisterProvisionPostResponse_tag_displayName {
        $result = new RegisterProvisionPostResponse_tag_displayName();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setRegisterProvisionPostResponseTagDisplayNameMember1(new RegisterProvisionPostResponse_tag_displayNameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getRegisterProvisionPostResponseTagDisplayNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getRegisterProvisionPostResponseTagDisplayNameMember1());
        }
        return [];
    }

    /**
     * Gets the registerProvisionPostResponse_tag_displayNameMember1 property value. Composed type representation for type RegisterProvisionPostResponse_tag_displayNameMember1
     * @return RegisterProvisionPostResponse_tag_displayNameMember1|null
    */
    public function getRegisterProvisionPostResponseTagDisplayNameMember1(): ?RegisterProvisionPostResponse_tag_displayNameMember1 {
        return $this->registerProvisionPostResponse_tag_displayNameMember1;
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
            $writer->writeObjectValue(null, $this->getRegisterProvisionPostResponseTagDisplayNameMember1());
        }
    }

    /**
     * Sets the registerProvisionPostResponse_tag_displayNameMember1 property value. Composed type representation for type RegisterProvisionPostResponse_tag_displayNameMember1
     * @param RegisterProvisionPostResponse_tag_displayNameMember1|null $value Value to set for the registerProvisionPostResponse_tag_displayNameMember1 property.
    */
    public function setRegisterProvisionPostResponseTagDisplayNameMember1(?RegisterProvisionPostResponse_tag_displayNameMember1 $value): void {
        $this->registerProvisionPostResponse_tag_displayNameMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
