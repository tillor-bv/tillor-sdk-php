<?php

namespace Tillor\Generated\Orgs\Item\Tasks\TimeTracker;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TimeTrackerPutRequestBody_noteMember1
*/
class TimeTrackerPutRequestBody_note implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TimeTrackerPutRequestBody_noteMember1|null $timeTrackerPutRequestBody_noteMember1 Composed type representation for type TimeTrackerPutRequestBody_noteMember1
    */
    private ?TimeTrackerPutRequestBody_noteMember1 $timeTrackerPutRequestBody_noteMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TimeTrackerPutRequestBody_note
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TimeTrackerPutRequestBody_note {
        $result = new TimeTrackerPutRequestBody_note();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTimeTrackerPutRequestBodyNoteMember1(new TimeTrackerPutRequestBody_noteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTimeTrackerPutRequestBodyNoteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTimeTrackerPutRequestBodyNoteMember1());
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
     * Gets the timeTrackerPutRequestBody_noteMember1 property value. Composed type representation for type TimeTrackerPutRequestBody_noteMember1
     * @return TimeTrackerPutRequestBody_noteMember1|null
    */
    public function getTimeTrackerPutRequestBodyNoteMember1(): ?TimeTrackerPutRequestBody_noteMember1 {
        return $this->timeTrackerPutRequestBody_noteMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTimeTrackerPutRequestBodyNoteMember1());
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
     * Sets the timeTrackerPutRequestBody_noteMember1 property value. Composed type representation for type TimeTrackerPutRequestBody_noteMember1
     * @param TimeTrackerPutRequestBody_noteMember1|null $value Value to set for the timeTrackerPutRequestBody_noteMember1 property.
    */
    public function setTimeTrackerPutRequestBodyNoteMember1(?TimeTrackerPutRequestBody_noteMember1 $value): void {
        $this->timeTrackerPutRequestBody_noteMember1 = $value;
    }

}
