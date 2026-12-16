<?php

namespace Tillor\Generated\Orgs\Item\TaskLabels\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, TaskLabelsPatchRequestBody_targetDaysMember1
*/
class TaskLabelsPatchRequestBody_targetDays implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var TaskLabelsPatchRequestBody_targetDaysMember1|null $taskLabelsPatchRequestBody_targetDaysMember1 Composed type representation for type TaskLabelsPatchRequestBody_targetDaysMember1
    */
    private ?TaskLabelsPatchRequestBody_targetDaysMember1 $taskLabelsPatchRequestBody_targetDaysMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskLabelsPatchRequestBody_targetDays
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskLabelsPatchRequestBody_targetDays {
        $result = new TaskLabelsPatchRequestBody_targetDays();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setTaskLabelsPatchRequestBodyTargetDaysMember1(new TaskLabelsPatchRequestBody_targetDaysMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskLabelsPatchRequestBodyTargetDaysMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskLabelsPatchRequestBodyTargetDaysMember1());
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
     * Gets the TaskLabelsPatchRequestBody_targetDaysMember1 property value. Composed type representation for type TaskLabelsPatchRequestBody_targetDaysMember1
     * @return TaskLabelsPatchRequestBody_targetDaysMember1|null
    */
    public function getTaskLabelsPatchRequestBodyTargetDaysMember1(): ?TaskLabelsPatchRequestBody_targetDaysMember1 {
        return $this->taskLabelsPatchRequestBody_targetDaysMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getTaskLabelsPatchRequestBodyTargetDaysMember1());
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
     * Sets the TaskLabelsPatchRequestBody_targetDaysMember1 property value. Composed type representation for type TaskLabelsPatchRequestBody_targetDaysMember1
     * @param TaskLabelsPatchRequestBody_targetDaysMember1|null $value Value to set for the TaskLabelsPatchRequestBody_targetDaysMember1 property.
    */
    public function setTaskLabelsPatchRequestBodyTargetDaysMember1(?TaskLabelsPatchRequestBody_targetDaysMember1 $value): void {
        $this->taskLabelsPatchRequestBody_targetDaysMember1 = $value;
    }

}
