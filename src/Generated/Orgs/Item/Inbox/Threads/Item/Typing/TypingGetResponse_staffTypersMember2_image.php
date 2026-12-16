<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Typing;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TypingGetResponse_staffTypersMember2_imageMember1
*/
class TypingGetResponse_staffTypersMember2_image implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TypingGetResponse_staffTypersMember2_imageMember1|null $typingGetResponse_staffTypersMember2_imageMember1 Composed type representation for type TypingGetResponse_staffTypersMember2_imageMember1
    */
    private ?TypingGetResponse_staffTypersMember2_imageMember1 $typingGetResponse_staffTypersMember2_imageMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TypingGetResponse_staffTypersMember2_image
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TypingGetResponse_staffTypersMember2_image {
        $result = new TypingGetResponse_staffTypersMember2_image();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTypingGetResponseStaffTypersMember2ImageMember1(new TypingGetResponse_staffTypersMember2_imageMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTypingGetResponseStaffTypersMember2ImageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTypingGetResponseStaffTypersMember2ImageMember1());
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
     * Gets the typingGetResponse_staffTypersMember2_imageMember1 property value. Composed type representation for type TypingGetResponse_staffTypersMember2_imageMember1
     * @return TypingGetResponse_staffTypersMember2_imageMember1|null
    */
    public function getTypingGetResponseStaffTypersMember2ImageMember1(): ?TypingGetResponse_staffTypersMember2_imageMember1 {
        return $this->typingGetResponse_staffTypersMember2_imageMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTypingGetResponseStaffTypersMember2ImageMember1());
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
     * Sets the typingGetResponse_staffTypersMember2_imageMember1 property value. Composed type representation for type TypingGetResponse_staffTypersMember2_imageMember1
     * @param TypingGetResponse_staffTypersMember2_imageMember1|null $value Value to set for the typingGetResponse_staffTypersMember2_imageMember1 property.
    */
    public function setTypingGetResponseStaffTypersMember2ImageMember1(?TypingGetResponse_staffTypersMember2_imageMember1 $value): void {
        $this->typingGetResponse_staffTypersMember2_imageMember1 = $value;
    }

}
