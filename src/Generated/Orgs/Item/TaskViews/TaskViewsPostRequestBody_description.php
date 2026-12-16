<?php

namespace Tillor\Generated\Orgs\Item\TaskViews;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TaskViewsPostRequestBody_descriptionMember1
*/
class TaskViewsPostRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TaskViewsPostRequestBody_descriptionMember1|null $taskViewsPostRequestBody_descriptionMember1 Composed type representation for type TaskViewsPostRequestBody_descriptionMember1
    */
    private ?TaskViewsPostRequestBody_descriptionMember1 $taskViewsPostRequestBody_descriptionMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskViewsPostRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskViewsPostRequestBody_description {
        $result = new TaskViewsPostRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTaskViewsPostRequestBodyDescriptionMember1(new TaskViewsPostRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskViewsPostRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskViewsPostRequestBodyDescriptionMember1());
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
     * Gets the taskViewsPostRequestBody_descriptionMember1 property value. Composed type representation for type TaskViewsPostRequestBody_descriptionMember1
     * @return TaskViewsPostRequestBody_descriptionMember1|null
    */
    public function getTaskViewsPostRequestBodyDescriptionMember1(): ?TaskViewsPostRequestBody_descriptionMember1 {
        return $this->taskViewsPostRequestBody_descriptionMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTaskViewsPostRequestBodyDescriptionMember1());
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
     * Sets the taskViewsPostRequestBody_descriptionMember1 property value. Composed type representation for type TaskViewsPostRequestBody_descriptionMember1
     * @param TaskViewsPostRequestBody_descriptionMember1|null $value Value to set for the taskViewsPostRequestBody_descriptionMember1 property.
    */
    public function setTaskViewsPostRequestBodyDescriptionMember1(?TaskViewsPostRequestBody_descriptionMember1 $value): void {
        $this->taskViewsPostRequestBody_descriptionMember1 = $value;
    }

}
