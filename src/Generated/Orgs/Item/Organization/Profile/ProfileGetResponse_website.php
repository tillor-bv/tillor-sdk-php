<?php

namespace Tillor\Generated\Orgs\Item\Organization\Profile;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ProfileGetResponse_websiteMember1, string
*/
class ProfileGetResponse_website implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ProfileGetResponse_websiteMember1|null $profileGetResponse_websiteMember1 Composed type representation for type ProfileGetResponse_websiteMember1
    */
    private ?ProfileGetResponse_websiteMember1 $profileGetResponse_websiteMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProfileGetResponse_website
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProfileGetResponse_website {
        $result = new ProfileGetResponse_website();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setProfileGetResponseWebsiteMember1(new ProfileGetResponse_websiteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProfileGetResponseWebsiteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProfileGetResponseWebsiteMember1());
        }
        return [];
    }

    /**
     * Gets the profileGetResponse_websiteMember1 property value. Composed type representation for type ProfileGetResponse_websiteMember1
     * @return ProfileGetResponse_websiteMember1|null
    */
    public function getProfileGetResponseWebsiteMember1(): ?ProfileGetResponse_websiteMember1 {
        return $this->profileGetResponse_websiteMember1;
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
            $writer->writeObjectValue(null, $this->getProfileGetResponseWebsiteMember1());
        }
    }

    /**
     * Sets the profileGetResponse_websiteMember1 property value. Composed type representation for type ProfileGetResponse_websiteMember1
     * @param ProfileGetResponse_websiteMember1|null $value Value to set for the profileGetResponse_websiteMember1 property.
    */
    public function setProfileGetResponseWebsiteMember1(?ProfileGetResponse_websiteMember1 $value): void {
        $this->profileGetResponse_websiteMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
