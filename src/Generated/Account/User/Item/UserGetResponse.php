<?php

namespace Tillor\Generated\Account\User\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes UserGetResponseMember1, UserGetResponseMember2
*/
class UserGetResponse implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var UserGetResponseMember1|null $userGetResponseMember1 Composed type representation for type UserGetResponseMember1
    */
    private ?UserGetResponseMember1 $userGetResponseMember1 = null;
    
    /**
     * @var UserGetResponseMember2|null $userGetResponseMember2 Composed type representation for type UserGetResponseMember2
    */
    private ?UserGetResponseMember2 $userGetResponseMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserGetResponse {
        $result = new UserGetResponse();
        $result->setUserGetResponseMember1(new UserGetResponseMember1());
        $result->setUserGetResponseMember2(new UserGetResponseMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUserGetResponseMember1() !== null || $this->getUserGetResponseMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUserGetResponseMember1(), $this->getUserGetResponseMember2());
        }
        return [];
    }

    /**
     * Gets the UserGetResponseMember1 property value. Composed type representation for type UserGetResponseMember1
     * @return UserGetResponseMember1|null
    */
    public function getUserGetResponseMember1(): ?UserGetResponseMember1 {
        return $this->userGetResponseMember1;
    }

    /**
     * Gets the UserGetResponseMember2 property value. Composed type representation for type UserGetResponseMember2
     * @return UserGetResponseMember2|null
    */
    public function getUserGetResponseMember2(): ?UserGetResponseMember2 {
        return $this->userGetResponseMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getUserGetResponseMember1(), $this->getUserGetResponseMember2());
    }

    /**
     * Sets the UserGetResponseMember1 property value. Composed type representation for type UserGetResponseMember1
     * @param UserGetResponseMember1|null $value Value to set for the UserGetResponseMember1 property.
    */
    public function setUserGetResponseMember1(?UserGetResponseMember1 $value): void {
        $this->userGetResponseMember1 = $value;
    }

    /**
     * Sets the UserGetResponseMember2 property value. Composed type representation for type UserGetResponseMember2
     * @param UserGetResponseMember2|null $value Value to set for the UserGetResponseMember2 property.
    */
    public function setUserGetResponseMember2(?UserGetResponseMember2 $value): void {
        $this->userGetResponseMember2 = $value;
    }

}
