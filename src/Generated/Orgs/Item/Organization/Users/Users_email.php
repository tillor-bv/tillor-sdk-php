<?php

namespace Tillor\Generated\Orgs\Item\Organization\Users;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, Users_emailMember1
*/
class Users_email implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var Users_emailMember1|null $users_emailMember1 Composed type representation for type Users_emailMember1
    */
    private ?Users_emailMember1 $users_emailMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Users_email
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Users_email {
        $result = new Users_email();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setUsersEmailMember1(new Users_emailMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUsersEmailMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUsersEmailMember1());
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
     * Gets the users_emailMember1 property value. Composed type representation for type Users_emailMember1
     * @return Users_emailMember1|null
    */
    public function getUsersEmailMember1(): ?Users_emailMember1 {
        return $this->users_emailMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getUsersEmailMember1());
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
     * Sets the users_emailMember1 property value. Composed type representation for type Users_emailMember1
     * @param Users_emailMember1|null $value Value to set for the users_emailMember1 property.
    */
    public function setUsersEmailMember1(?Users_emailMember1 $value): void {
        $this->users_emailMember1 = $value;
    }

}
