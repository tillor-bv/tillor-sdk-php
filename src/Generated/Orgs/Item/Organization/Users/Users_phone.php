<?php

namespace Tillor\Generated\Orgs\Item\Organization\Users;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, Users_phoneMember1
*/
class Users_phone implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var Users_phoneMember1|null $users_phoneMember1 Composed type representation for type Users_phoneMember1
    */
    private ?Users_phoneMember1 $users_phoneMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Users_phone
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Users_phone {
        $result = new Users_phone();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setUsersPhoneMember1(new Users_phoneMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUsersPhoneMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUsersPhoneMember1());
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
     * Gets the users_phoneMember1 property value. Composed type representation for type Users_phoneMember1
     * @return Users_phoneMember1|null
    */
    public function getUsersPhoneMember1(): ?Users_phoneMember1 {
        return $this->users_phoneMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getUsersPhoneMember1());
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
     * Sets the users_phoneMember1 property value. Composed type representation for type Users_phoneMember1
     * @param Users_phoneMember1|null $value Value to set for the users_phoneMember1 property.
    */
    public function setUsersPhoneMember1(?Users_phoneMember1 $value): void {
        $this->users_phoneMember1 = $value;
    }

}
