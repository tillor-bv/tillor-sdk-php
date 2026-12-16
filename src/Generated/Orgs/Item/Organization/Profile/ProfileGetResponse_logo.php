<?php

namespace Tillor\Generated\Orgs\Item\Organization\Profile;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ProfileGetResponse_logoMember1, string
*/
class ProfileGetResponse_logo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ProfileGetResponse_logoMember1|null $profileGetResponse_logoMember1 Composed type representation for type ProfileGetResponse_logoMember1
    */
    private ?ProfileGetResponse_logoMember1 $profileGetResponse_logoMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProfileGetResponse_logo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProfileGetResponse_logo {
        $result = new ProfileGetResponse_logo();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setProfileGetResponseLogoMember1(new ProfileGetResponse_logoMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProfileGetResponseLogoMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProfileGetResponseLogoMember1());
        }
        return [];
    }

    /**
     * Gets the profileGetResponse_logoMember1 property value. Composed type representation for type ProfileGetResponse_logoMember1
     * @return ProfileGetResponse_logoMember1|null
    */
    public function getProfileGetResponseLogoMember1(): ?ProfileGetResponse_logoMember1 {
        return $this->profileGetResponse_logoMember1;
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
            $writer->writeObjectValue(null, $this->getProfileGetResponseLogoMember1());
        }
    }

    /**
     * Sets the profileGetResponse_logoMember1 property value. Composed type representation for type ProfileGetResponse_logoMember1
     * @param ProfileGetResponse_logoMember1|null $value Value to set for the profileGetResponse_logoMember1 property.
    */
    public function setProfileGetResponseLogoMember1(?ProfileGetResponse_logoMember1 $value): void {
        $this->profileGetResponse_logoMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
