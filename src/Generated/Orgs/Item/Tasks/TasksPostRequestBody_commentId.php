<?php

namespace Tillor\Generated\Orgs\Item\Tasks;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TasksPostRequestBody_commentIdMember1
*/
class TasksPostRequestBody_commentId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TasksPostRequestBody_commentIdMember1|null $tasksPostRequestBody_commentIdMember1 Composed type representation for type TasksPostRequestBody_commentIdMember1
    */
    private ?TasksPostRequestBody_commentIdMember1 $tasksPostRequestBody_commentIdMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TasksPostRequestBody_commentId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TasksPostRequestBody_commentId {
        $result = new TasksPostRequestBody_commentId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTasksPostRequestBodyCommentIdMember1(new TasksPostRequestBody_commentIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTasksPostRequestBodyCommentIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTasksPostRequestBodyCommentIdMember1());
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
     * Gets the tasksPostRequestBody_commentIdMember1 property value. Composed type representation for type TasksPostRequestBody_commentIdMember1
     * @return TasksPostRequestBody_commentIdMember1|null
    */
    public function getTasksPostRequestBodyCommentIdMember1(): ?TasksPostRequestBody_commentIdMember1 {
        return $this->tasksPostRequestBody_commentIdMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTasksPostRequestBodyCommentIdMember1());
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
     * Sets the tasksPostRequestBody_commentIdMember1 property value. Composed type representation for type TasksPostRequestBody_commentIdMember1
     * @param TasksPostRequestBody_commentIdMember1|null $value Value to set for the tasksPostRequestBody_commentIdMember1 property.
    */
    public function setTasksPostRequestBodyCommentIdMember1(?TasksPostRequestBody_commentIdMember1 $value): void {
        $this->tasksPostRequestBody_commentIdMember1 = $value;
    }

}
