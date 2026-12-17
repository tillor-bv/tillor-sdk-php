<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Typing;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TypingGetResponse_staffTypersMember1, TypingGetResponse_staffTypersMember2
*/
class TypingGetResponse_staffTypers implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var TypingGetResponse_staffTypersMember1|null $typingGetResponse_staffTypersMember1 Composed type representation for type TypingGetResponse_staffTypersMember1
    */
    private ?TypingGetResponse_staffTypersMember1 $typingGetResponse_staffTypersMember1 = null;
    
    /**
     * @var TypingGetResponse_staffTypersMember2|null $typingGetResponse_staffTypersMember2 Composed type representation for type TypingGetResponse_staffTypersMember2
    */
    private ?TypingGetResponse_staffTypersMember2 $typingGetResponse_staffTypersMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TypingGetResponse_staffTypers
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TypingGetResponse_staffTypers {
        $result = new TypingGetResponse_staffTypers();
        $result->setTypingGetResponseStaffTypersMember1(new TypingGetResponse_staffTypersMember1());
        $result->setTypingGetResponseStaffTypersMember2(new TypingGetResponse_staffTypersMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTypingGetResponseStaffTypersMember1() !== null || $this->getTypingGetResponseStaffTypersMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTypingGetResponseStaffTypersMember1(), $this->getTypingGetResponseStaffTypersMember2());
        }
        return [];
    }

    /**
     * Gets the typingGetResponse_staffTypersMember1 property value. Composed type representation for type TypingGetResponse_staffTypersMember1
     * @return TypingGetResponse_staffTypersMember1|null
    */
    public function getTypingGetResponseStaffTypersMember1(): ?TypingGetResponse_staffTypersMember1 {
        return $this->typingGetResponse_staffTypersMember1;
    }

    /**
     * Gets the typingGetResponse_staffTypersMember2 property value. Composed type representation for type TypingGetResponse_staffTypersMember2
     * @return TypingGetResponse_staffTypersMember2|null
    */
    public function getTypingGetResponseStaffTypersMember2(): ?TypingGetResponse_staffTypersMember2 {
        return $this->typingGetResponse_staffTypersMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTypingGetResponseStaffTypersMember1(), $this->getTypingGetResponseStaffTypersMember2());
    }

    /**
     * Sets the typingGetResponse_staffTypersMember1 property value. Composed type representation for type TypingGetResponse_staffTypersMember1
     * @param TypingGetResponse_staffTypersMember1|null $value Value to set for the typingGetResponse_staffTypersMember1 property.
    */
    public function setTypingGetResponseStaffTypersMember1(?TypingGetResponse_staffTypersMember1 $value): void {
        $this->typingGetResponse_staffTypersMember1 = $value;
    }

    /**
     * Sets the typingGetResponse_staffTypersMember2 property value. Composed type representation for type TypingGetResponse_staffTypersMember2
     * @param TypingGetResponse_staffTypersMember2|null $value Value to set for the typingGetResponse_staffTypersMember2 property.
    */
    public function setTypingGetResponseStaffTypersMember2(?TypingGetResponse_staffTypersMember2 $value): void {
        $this->typingGetResponse_staffTypersMember2 = $value;
    }

}
