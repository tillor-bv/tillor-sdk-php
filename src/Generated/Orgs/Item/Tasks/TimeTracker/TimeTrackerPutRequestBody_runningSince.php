<?php

namespace Tillor\Generated\Orgs\Item\Tasks\TimeTracker;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, TimeTrackerPutRequestBody_runningSinceMember1
*/
class TimeTrackerPutRequestBody_runningSince implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var TimeTrackerPutRequestBody_runningSinceMember1|null $timeTrackerPutRequestBody_runningSinceMember1 Composed type representation for type TimeTrackerPutRequestBody_runningSinceMember1
    */
    private ?TimeTrackerPutRequestBody_runningSinceMember1 $timeTrackerPutRequestBody_runningSinceMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TimeTrackerPutRequestBody_runningSince
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TimeTrackerPutRequestBody_runningSince {
        $result = new TimeTrackerPutRequestBody_runningSince();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setTimeTrackerPutRequestBodyRunningSinceMember1(new TimeTrackerPutRequestBody_runningSinceMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTimeTrackerPutRequestBodyRunningSinceMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTimeTrackerPutRequestBodyRunningSinceMember1());
        }
        return [];
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        return $this->integer;
    }

    /**
     * Gets the timeTrackerPutRequestBody_runningSinceMember1 property value. Composed type representation for type TimeTrackerPutRequestBody_runningSinceMember1
     * @return TimeTrackerPutRequestBody_runningSinceMember1|null
    */
    public function getTimeTrackerPutRequestBodyRunningSinceMember1(): ?TimeTrackerPutRequestBody_runningSinceMember1 {
        return $this->timeTrackerPutRequestBody_runningSinceMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getTimeTrackerPutRequestBodyRunningSinceMember1());
        }
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

    /**
     * Sets the timeTrackerPutRequestBody_runningSinceMember1 property value. Composed type representation for type TimeTrackerPutRequestBody_runningSinceMember1
     * @param TimeTrackerPutRequestBody_runningSinceMember1|null $value Value to set for the timeTrackerPutRequestBody_runningSinceMember1 property.
    */
    public function setTimeTrackerPutRequestBodyRunningSinceMember1(?TimeTrackerPutRequestBody_runningSinceMember1 $value): void {
        $this->timeTrackerPutRequestBody_runningSinceMember1 = $value;
    }

}
