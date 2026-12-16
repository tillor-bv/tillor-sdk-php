<?php

namespace Tillor\Generated\Orgs\Item\Organization\Profile;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ProfileGetResponse_zipCodeMember1, string
*/
class ProfileGetResponse_zipCode implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ProfileGetResponse_zipCodeMember1|null $profileGetResponse_zipCodeMember1 Composed type representation for type ProfileGetResponse_zipCodeMember1
    */
    private ?ProfileGetResponse_zipCodeMember1 $profileGetResponse_zipCodeMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProfileGetResponse_zipCode
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProfileGetResponse_zipCode {
        $result = new ProfileGetResponse_zipCode();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setProfileGetResponseZipCodeMember1(new ProfileGetResponse_zipCodeMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProfileGetResponseZipCodeMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProfileGetResponseZipCodeMember1());
        }
        return [];
    }

    /**
     * Gets the profileGetResponse_zipCodeMember1 property value. Composed type representation for type ProfileGetResponse_zipCodeMember1
     * @return ProfileGetResponse_zipCodeMember1|null
    */
    public function getProfileGetResponseZipCodeMember1(): ?ProfileGetResponse_zipCodeMember1 {
        return $this->profileGetResponse_zipCodeMember1;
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
            $writer->writeObjectValue(null, $this->getProfileGetResponseZipCodeMember1());
        }
    }

    /**
     * Sets the profileGetResponse_zipCodeMember1 property value. Composed type representation for type ProfileGetResponse_zipCodeMember1
     * @param ProfileGetResponse_zipCodeMember1|null $value Value to set for the profileGetResponse_zipCodeMember1 property.
    */
    public function setProfileGetResponseZipCodeMember1(?ProfileGetResponse_zipCodeMember1 $value): void {
        $this->profileGetResponse_zipCodeMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
