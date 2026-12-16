<?php

namespace Tillor\Generated\Orgs\Item\TaskViews;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TaskViewsPostRequestBody_iconMember1
*/
class TaskViewsPostRequestBody_icon implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TaskViewsPostRequestBody_iconMember1|null $taskViewsPostRequestBody_iconMember1 Composed type representation for type TaskViewsPostRequestBody_iconMember1
    */
    private ?TaskViewsPostRequestBody_iconMember1 $taskViewsPostRequestBody_iconMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskViewsPostRequestBody_icon
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskViewsPostRequestBody_icon {
        $result = new TaskViewsPostRequestBody_icon();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTaskViewsPostRequestBodyIconMember1(new TaskViewsPostRequestBody_iconMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskViewsPostRequestBodyIconMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskViewsPostRequestBodyIconMember1());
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
     * Gets the taskViewsPostRequestBody_iconMember1 property value. Composed type representation for type TaskViewsPostRequestBody_iconMember1
     * @return TaskViewsPostRequestBody_iconMember1|null
    */
    public function getTaskViewsPostRequestBodyIconMember1(): ?TaskViewsPostRequestBody_iconMember1 {
        return $this->taskViewsPostRequestBody_iconMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTaskViewsPostRequestBodyIconMember1());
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
     * Sets the taskViewsPostRequestBody_iconMember1 property value. Composed type representation for type TaskViewsPostRequestBody_iconMember1
     * @param TaskViewsPostRequestBody_iconMember1|null $value Value to set for the taskViewsPostRequestBody_iconMember1 property.
    */
    public function setTaskViewsPostRequestBodyIconMember1(?TaskViewsPostRequestBody_iconMember1 $value): void {
        $this->taskViewsPostRequestBody_iconMember1 = $value;
    }

}
