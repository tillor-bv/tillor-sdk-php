<?php

namespace Tillor\Generated\Account\User\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, UserGetResponseMember1_emailMember1
*/
class UserGetResponseMember1_email implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var UserGetResponseMember1_emailMember1|null $userGetResponseMember1_emailMember1 Composed type representation for type UserGetResponseMember1_emailMember1
    */
    private ?UserGetResponseMember1_emailMember1 $userGetResponseMember1_emailMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserGetResponseMember1_email
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserGetResponseMember1_email {
        $result = new UserGetResponseMember1_email();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setUserGetResponseMember1EmailMember1(new UserGetResponseMember1_emailMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUserGetResponseMember1EmailMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUserGetResponseMember1EmailMember1());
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
     * Gets the UserGetResponseMember1_emailMember1 property value. Composed type representation for type UserGetResponseMember1_emailMember1
     * @return UserGetResponseMember1_emailMember1|null
    */
    public function getUserGetResponseMember1EmailMember1(): ?UserGetResponseMember1_emailMember1 {
        return $this->userGetResponseMember1_emailMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getUserGetResponseMember1EmailMember1());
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
     * Sets the UserGetResponseMember1_emailMember1 property value. Composed type representation for type UserGetResponseMember1_emailMember1
     * @param UserGetResponseMember1_emailMember1|null $value Value to set for the UserGetResponseMember1_emailMember1 property.
    */
    public function setUserGetResponseMember1EmailMember1(?UserGetResponseMember1_emailMember1 $value): void {
        $this->userGetResponseMember1_emailMember1 = $value;
    }

}
