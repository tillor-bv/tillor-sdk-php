<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TaskViewWithRelations_definitionMember1_lanes_colorMember1
*/
class TaskViewWithRelations_definitionMember1_lanes_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TaskViewWithRelations_definitionMember1_lanes_colorMember1|null $taskViewWithRelations_definitionMember1_lanes_colorMember1 Composed type representation for type TaskViewWithRelations_definitionMember1_lanes_colorMember1
    */
    private ?TaskViewWithRelations_definitionMember1_lanes_colorMember1 $taskViewWithRelations_definitionMember1_lanes_colorMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskViewWithRelations_definitionMember1_lanes_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskViewWithRelations_definitionMember1_lanes_color {
        $result = new TaskViewWithRelations_definitionMember1_lanes_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTaskViewWithRelationsDefinitionMember1LanesColorMember1(new TaskViewWithRelations_definitionMember1_lanes_colorMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskViewWithRelationsDefinitionMember1LanesColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskViewWithRelationsDefinitionMember1LanesColorMember1());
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
     * Gets the TaskViewWithRelations_definitionMember1_lanes_colorMember1 property value. Composed type representation for type TaskViewWithRelations_definitionMember1_lanes_colorMember1
     * @return TaskViewWithRelations_definitionMember1_lanes_colorMember1|null
    */
    public function getTaskViewWithRelationsDefinitionMember1LanesColorMember1(): ?TaskViewWithRelations_definitionMember1_lanes_colorMember1 {
        return $this->taskViewWithRelations_definitionMember1_lanes_colorMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTaskViewWithRelationsDefinitionMember1LanesColorMember1());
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
     * Sets the TaskViewWithRelations_definitionMember1_lanes_colorMember1 property value. Composed type representation for type TaskViewWithRelations_definitionMember1_lanes_colorMember1
     * @param TaskViewWithRelations_definitionMember1_lanes_colorMember1|null $value Value to set for the TaskViewWithRelations_definitionMember1_lanes_colorMember1 property.
    */
    public function setTaskViewWithRelationsDefinitionMember1LanesColorMember1(?TaskViewWithRelations_definitionMember1_lanes_colorMember1 $value): void {
        $this->taskViewWithRelations_definitionMember1_lanes_colorMember1 = $value;
    }

}
