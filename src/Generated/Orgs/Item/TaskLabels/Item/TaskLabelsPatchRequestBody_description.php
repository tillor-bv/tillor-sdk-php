<?php

namespace Tillor\Generated\Orgs\Item\TaskLabels\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TaskLabelsPatchRequestBody_descriptionMember1
*/
class TaskLabelsPatchRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TaskLabelsPatchRequestBody_descriptionMember1|null $taskLabelsPatchRequestBody_descriptionMember1 Composed type representation for type TaskLabelsPatchRequestBody_descriptionMember1
    */
    private ?TaskLabelsPatchRequestBody_descriptionMember1 $taskLabelsPatchRequestBody_descriptionMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskLabelsPatchRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskLabelsPatchRequestBody_description {
        $result = new TaskLabelsPatchRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTaskLabelsPatchRequestBodyDescriptionMember1(new TaskLabelsPatchRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskLabelsPatchRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskLabelsPatchRequestBodyDescriptionMember1());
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
     * Gets the TaskLabelsPatchRequestBody_descriptionMember1 property value. Composed type representation for type TaskLabelsPatchRequestBody_descriptionMember1
     * @return TaskLabelsPatchRequestBody_descriptionMember1|null
    */
    public function getTaskLabelsPatchRequestBodyDescriptionMember1(): ?TaskLabelsPatchRequestBody_descriptionMember1 {
        return $this->taskLabelsPatchRequestBody_descriptionMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTaskLabelsPatchRequestBodyDescriptionMember1());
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
     * Sets the TaskLabelsPatchRequestBody_descriptionMember1 property value. Composed type representation for type TaskLabelsPatchRequestBody_descriptionMember1
     * @param TaskLabelsPatchRequestBody_descriptionMember1|null $value Value to set for the TaskLabelsPatchRequestBody_descriptionMember1 property.
    */
    public function setTaskLabelsPatchRequestBodyDescriptionMember1(?TaskLabelsPatchRequestBody_descriptionMember1 $value): void {
        $this->taskLabelsPatchRequestBody_descriptionMember1 = $value;
    }

}
