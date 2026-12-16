<?php

namespace Tillor\Generated\Orgs\Item\Tasks;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DateTime, TasksPostRequestBody_dueDateMember1
*/
class TasksPostRequestBody_dueDate implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * @var TasksPostRequestBody_dueDateMember1|null $tasksPostRequestBody_dueDateMember1 Composed type representation for type TasksPostRequestBody_dueDateMember1
    */
    private ?TasksPostRequestBody_dueDateMember1 $tasksPostRequestBody_dueDateMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TasksPostRequestBody_dueDate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TasksPostRequestBody_dueDate {
        $result = new TasksPostRequestBody_dueDate();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setTasksPostRequestBodyDueDateMember1(new TasksPostRequestBody_dueDateMember1());
        }
        return $result;
    }

    /**
     * Gets the DateTimeOffset property value. Composed type representation for type DateTime
     * @return DateTime|null
    */
    public function getDateTimeOffset(): ?DateTime {
        return $this->dateTimeOffset;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTasksPostRequestBodyDueDateMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTasksPostRequestBodyDueDateMember1());
        }
        return [];
    }

    /**
     * Gets the tasksPostRequestBody_dueDateMember1 property value. Composed type representation for type TasksPostRequestBody_dueDateMember1
     * @return TasksPostRequestBody_dueDateMember1|null
    */
    public function getTasksPostRequestBodyDueDateMember1(): ?TasksPostRequestBody_dueDateMember1 {
        return $this->tasksPostRequestBody_dueDateMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getTasksPostRequestBodyDueDateMember1());
        }
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

    /**
     * Sets the tasksPostRequestBody_dueDateMember1 property value. Composed type representation for type TasksPostRequestBody_dueDateMember1
     * @param TasksPostRequestBody_dueDateMember1|null $value Value to set for the tasksPostRequestBody_dueDateMember1 property.
    */
    public function setTasksPostRequestBodyDueDateMember1(?TasksPostRequestBody_dueDateMember1 $value): void {
        $this->tasksPostRequestBody_dueDateMember1 = $value;
    }

}
