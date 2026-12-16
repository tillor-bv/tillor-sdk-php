<?php

namespace Tillor\Generated\Orgs\Item\TaskLabels;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, TaskLabelsPostRequestBody_targetDaysMember1
*/
class TaskLabelsPostRequestBody_targetDays implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var TaskLabelsPostRequestBody_targetDaysMember1|null $taskLabelsPostRequestBody_targetDaysMember1 Composed type representation for type TaskLabelsPostRequestBody_targetDaysMember1
    */
    private ?TaskLabelsPostRequestBody_targetDaysMember1 $taskLabelsPostRequestBody_targetDaysMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskLabelsPostRequestBody_targetDays
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskLabelsPostRequestBody_targetDays {
        $result = new TaskLabelsPostRequestBody_targetDays();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setTaskLabelsPostRequestBodyTargetDaysMember1(new TaskLabelsPostRequestBody_targetDaysMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskLabelsPostRequestBodyTargetDaysMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskLabelsPostRequestBodyTargetDaysMember1());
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
     * Gets the taskLabelsPostRequestBody_targetDaysMember1 property value. Composed type representation for type TaskLabelsPostRequestBody_targetDaysMember1
     * @return TaskLabelsPostRequestBody_targetDaysMember1|null
    */
    public function getTaskLabelsPostRequestBodyTargetDaysMember1(): ?TaskLabelsPostRequestBody_targetDaysMember1 {
        return $this->taskLabelsPostRequestBody_targetDaysMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getTaskLabelsPostRequestBodyTargetDaysMember1());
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
     * Sets the taskLabelsPostRequestBody_targetDaysMember1 property value. Composed type representation for type TaskLabelsPostRequestBody_targetDaysMember1
     * @param TaskLabelsPostRequestBody_targetDaysMember1|null $value Value to set for the taskLabelsPostRequestBody_targetDaysMember1 property.
    */
    public function setTaskLabelsPostRequestBodyTargetDaysMember1(?TaskLabelsPostRequestBody_targetDaysMember1 $value): void {
        $this->taskLabelsPostRequestBody_targetDaysMember1 = $value;
    }

}
