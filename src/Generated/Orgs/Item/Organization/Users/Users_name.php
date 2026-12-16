<?php

namespace Tillor\Generated\Orgs\Item\Organization\Users;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, Users_nameMember1
*/
class Users_name implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var Users_nameMember1|null $users_nameMember1 Composed type representation for type Users_nameMember1
    */
    private ?Users_nameMember1 $users_nameMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Users_name
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Users_name {
        $result = new Users_name();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setUsersNameMember1(new Users_nameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUsersNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUsersNameMember1());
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
     * Gets the users_nameMember1 property value. Composed type representation for type Users_nameMember1
     * @return Users_nameMember1|null
    */
    public function getUsersNameMember1(): ?Users_nameMember1 {
        return $this->users_nameMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getUsersNameMember1());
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
     * Sets the users_nameMember1 property value. Composed type representation for type Users_nameMember1
     * @param Users_nameMember1|null $value Value to set for the users_nameMember1 property.
    */
    public function setUsersNameMember1(?Users_nameMember1 $value): void {
        $this->users_nameMember1 = $value;
    }

}
