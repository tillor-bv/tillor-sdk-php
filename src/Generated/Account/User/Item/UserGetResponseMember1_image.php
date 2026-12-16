<?php

namespace Tillor\Generated\Account\User\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, UserGetResponseMember1_imageMember1
*/
class UserGetResponseMember1_image implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var UserGetResponseMember1_imageMember1|null $userGetResponseMember1_imageMember1 Composed type representation for type UserGetResponseMember1_imageMember1
    */
    private ?UserGetResponseMember1_imageMember1 $userGetResponseMember1_imageMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserGetResponseMember1_image
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserGetResponseMember1_image {
        $result = new UserGetResponseMember1_image();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setUserGetResponseMember1ImageMember1(new UserGetResponseMember1_imageMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUserGetResponseMember1ImageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUserGetResponseMember1ImageMember1());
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
     * Gets the UserGetResponseMember1_imageMember1 property value. Composed type representation for type UserGetResponseMember1_imageMember1
     * @return UserGetResponseMember1_imageMember1|null
    */
    public function getUserGetResponseMember1ImageMember1(): ?UserGetResponseMember1_imageMember1 {
        return $this->userGetResponseMember1_imageMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getUserGetResponseMember1ImageMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the UserGetResponseMember1_imageMember1 property value. Composed type representation for type UserGetResponseMember1_imageMember1
     * @param UserGetResponseMember1_imageMember1|null $value Value to set for the UserGetResponseMember1_imageMember1 property.
    */
    public function setUserGetResponseMember1ImageMember1(?UserGetResponseMember1_imageMember1 $value): void {
        $this->userGetResponseMember1_imageMember1 = $value;
    }

}
