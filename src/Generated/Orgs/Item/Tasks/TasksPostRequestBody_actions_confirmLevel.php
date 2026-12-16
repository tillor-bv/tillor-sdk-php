<?php

namespace Tillor\Generated\Orgs\Item\Tasks;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TasksPostRequestBody_actions_confirmLevelMember1
*/
class TasksPostRequestBody_actions_confirmLevel implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TasksPostRequestBody_actions_confirmLevelMember1|null $tasksPostRequestBody_actions_confirmLevelMember1 Composed type representation for type TasksPostRequestBody_actions_confirmLevelMember1
    */
    private ?TasksPostRequestBody_actions_confirmLevelMember1 $tasksPostRequestBody_actions_confirmLevelMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TasksPostRequestBody_actions_confirmLevel
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TasksPostRequestBody_actions_confirmLevel {
        $result = new TasksPostRequestBody_actions_confirmLevel();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTasksPostRequestBodyActionsConfirmLevelMember1(new TasksPostRequestBody_actions_confirmLevelMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTasksPostRequestBodyActionsConfirmLevelMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTasksPostRequestBodyActionsConfirmLevelMember1());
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
     * Gets the tasksPostRequestBody_actions_confirmLevelMember1 property value. Composed type representation for type TasksPostRequestBody_actions_confirmLevelMember1
     * @return TasksPostRequestBody_actions_confirmLevelMember1|null
    */
    public function getTasksPostRequestBodyActionsConfirmLevelMember1(): ?TasksPostRequestBody_actions_confirmLevelMember1 {
        return $this->tasksPostRequestBody_actions_confirmLevelMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTasksPostRequestBodyActionsConfirmLevelMember1());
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
     * Sets the tasksPostRequestBody_actions_confirmLevelMember1 property value. Composed type representation for type TasksPostRequestBody_actions_confirmLevelMember1
     * @param TasksPostRequestBody_actions_confirmLevelMember1|null $value Value to set for the tasksPostRequestBody_actions_confirmLevelMember1 property.
    */
    public function setTasksPostRequestBodyActionsConfirmLevelMember1(?TasksPostRequestBody_actions_confirmLevelMember1 $value): void {
        $this->tasksPostRequestBody_actions_confirmLevelMember1 = $value;
    }

}
