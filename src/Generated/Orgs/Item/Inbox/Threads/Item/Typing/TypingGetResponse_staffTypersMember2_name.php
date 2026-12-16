<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Typing;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TypingGetResponse_staffTypersMember2_nameMember1
*/
class TypingGetResponse_staffTypersMember2_name implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TypingGetResponse_staffTypersMember2_nameMember1|null $typingGetResponse_staffTypersMember2_nameMember1 Composed type representation for type TypingGetResponse_staffTypersMember2_nameMember1
    */
    private ?TypingGetResponse_staffTypersMember2_nameMember1 $typingGetResponse_staffTypersMember2_nameMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TypingGetResponse_staffTypersMember2_name
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TypingGetResponse_staffTypersMember2_name {
        $result = new TypingGetResponse_staffTypersMember2_name();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTypingGetResponseStaffTypersMember2NameMember1(new TypingGetResponse_staffTypersMember2_nameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTypingGetResponseStaffTypersMember2NameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTypingGetResponseStaffTypersMember2NameMember1());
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
     * Gets the typingGetResponse_staffTypersMember2_nameMember1 property value. Composed type representation for type TypingGetResponse_staffTypersMember2_nameMember1
     * @return TypingGetResponse_staffTypersMember2_nameMember1|null
    */
    public function getTypingGetResponseStaffTypersMember2NameMember1(): ?TypingGetResponse_staffTypersMember2_nameMember1 {
        return $this->typingGetResponse_staffTypersMember2_nameMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTypingGetResponseStaffTypersMember2NameMember1());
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
     * Sets the typingGetResponse_staffTypersMember2_nameMember1 property value. Composed type representation for type TypingGetResponse_staffTypersMember2_nameMember1
     * @param TypingGetResponse_staffTypersMember2_nameMember1|null $value Value to set for the typingGetResponse_staffTypersMember2_nameMember1 property.
    */
    public function setTypingGetResponseStaffTypersMember2NameMember1(?TypingGetResponse_staffTypersMember2_nameMember1 $value): void {
        $this->typingGetResponse_staffTypersMember2_nameMember1 = $value;
    }

}
