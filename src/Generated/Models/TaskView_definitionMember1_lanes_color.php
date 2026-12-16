<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TaskView_definitionMember1_lanes_colorMember1
*/
class TaskView_definitionMember1_lanes_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TaskView_definitionMember1_lanes_colorMember1|null $taskView_definitionMember1_lanes_colorMember1 Composed type representation for type TaskView_definitionMember1_lanes_colorMember1
    */
    private ?TaskView_definitionMember1_lanes_colorMember1 $taskView_definitionMember1_lanes_colorMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskView_definitionMember1_lanes_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskView_definitionMember1_lanes_color {
        $result = new TaskView_definitionMember1_lanes_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTaskViewDefinitionMember1LanesColorMember1(new TaskView_definitionMember1_lanes_colorMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskViewDefinitionMember1LanesColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskViewDefinitionMember1LanesColorMember1());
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
     * Gets the TaskView_definitionMember1_lanes_colorMember1 property value. Composed type representation for type TaskView_definitionMember1_lanes_colorMember1
     * @return TaskView_definitionMember1_lanes_colorMember1|null
    */
    public function getTaskViewDefinitionMember1LanesColorMember1(): ?TaskView_definitionMember1_lanes_colorMember1 {
        return $this->taskView_definitionMember1_lanes_colorMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTaskViewDefinitionMember1LanesColorMember1());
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
     * Sets the TaskView_definitionMember1_lanes_colorMember1 property value. Composed type representation for type TaskView_definitionMember1_lanes_colorMember1
     * @param TaskView_definitionMember1_lanes_colorMember1|null $value Value to set for the TaskView_definitionMember1_lanes_colorMember1 property.
    */
    public function setTaskViewDefinitionMember1LanesColorMember1(?TaskView_definitionMember1_lanes_colorMember1 $value): void {
        $this->taskView_definitionMember1_lanes_colorMember1 = $value;
    }

}
