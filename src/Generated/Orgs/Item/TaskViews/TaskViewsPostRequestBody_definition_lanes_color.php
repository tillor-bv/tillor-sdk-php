<?php

namespace Tillor\Generated\Orgs\Item\TaskViews;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TaskViewsPostRequestBody_definition_lanes_colorMember1
*/
class TaskViewsPostRequestBody_definition_lanes_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TaskViewsPostRequestBody_definition_lanes_colorMember1|null $taskViewsPostRequestBody_definition_lanes_colorMember1 Composed type representation for type TaskViewsPostRequestBody_definition_lanes_colorMember1
    */
    private ?TaskViewsPostRequestBody_definition_lanes_colorMember1 $taskViewsPostRequestBody_definition_lanes_colorMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskViewsPostRequestBody_definition_lanes_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskViewsPostRequestBody_definition_lanes_color {
        $result = new TaskViewsPostRequestBody_definition_lanes_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTaskViewsPostRequestBodyDefinitionLanesColorMember1(new TaskViewsPostRequestBody_definition_lanes_colorMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskViewsPostRequestBodyDefinitionLanesColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskViewsPostRequestBodyDefinitionLanesColorMember1());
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
     * Gets the taskViewsPostRequestBody_definition_lanes_colorMember1 property value. Composed type representation for type TaskViewsPostRequestBody_definition_lanes_colorMember1
     * @return TaskViewsPostRequestBody_definition_lanes_colorMember1|null
    */
    public function getTaskViewsPostRequestBodyDefinitionLanesColorMember1(): ?TaskViewsPostRequestBody_definition_lanes_colorMember1 {
        return $this->taskViewsPostRequestBody_definition_lanes_colorMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTaskViewsPostRequestBodyDefinitionLanesColorMember1());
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
     * Sets the taskViewsPostRequestBody_definition_lanes_colorMember1 property value. Composed type representation for type TaskViewsPostRequestBody_definition_lanes_colorMember1
     * @param TaskViewsPostRequestBody_definition_lanes_colorMember1|null $value Value to set for the taskViewsPostRequestBody_definition_lanes_colorMember1 property.
    */
    public function setTaskViewsPostRequestBodyDefinitionLanesColorMember1(?TaskViewsPostRequestBody_definition_lanes_colorMember1 $value): void {
        $this->taskViewsPostRequestBody_definition_lanes_colorMember1 = $value;
    }

}
