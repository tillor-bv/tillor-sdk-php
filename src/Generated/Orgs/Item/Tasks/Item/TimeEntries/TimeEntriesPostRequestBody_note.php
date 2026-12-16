<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\TimeEntries;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TimeEntriesPostRequestBody_noteMember1
*/
class TimeEntriesPostRequestBody_note implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TimeEntriesPostRequestBody_noteMember1|null $timeEntriesPostRequestBody_noteMember1 Composed type representation for type TimeEntriesPostRequestBody_noteMember1
    */
    private ?TimeEntriesPostRequestBody_noteMember1 $timeEntriesPostRequestBody_noteMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TimeEntriesPostRequestBody_note
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TimeEntriesPostRequestBody_note {
        $result = new TimeEntriesPostRequestBody_note();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTimeEntriesPostRequestBodyNoteMember1(new TimeEntriesPostRequestBody_noteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTimeEntriesPostRequestBodyNoteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTimeEntriesPostRequestBodyNoteMember1());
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
     * Gets the timeEntriesPostRequestBody_noteMember1 property value. Composed type representation for type TimeEntriesPostRequestBody_noteMember1
     * @return TimeEntriesPostRequestBody_noteMember1|null
    */
    public function getTimeEntriesPostRequestBodyNoteMember1(): ?TimeEntriesPostRequestBody_noteMember1 {
        return $this->timeEntriesPostRequestBody_noteMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTimeEntriesPostRequestBodyNoteMember1());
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
     * Sets the timeEntriesPostRequestBody_noteMember1 property value. Composed type representation for type TimeEntriesPostRequestBody_noteMember1
     * @param TimeEntriesPostRequestBody_noteMember1|null $value Value to set for the timeEntriesPostRequestBody_noteMember1 property.
    */
    public function setTimeEntriesPostRequestBodyNoteMember1(?TimeEntriesPostRequestBody_noteMember1 $value): void {
        $this->timeEntriesPostRequestBody_noteMember1 = $value;
    }

}
