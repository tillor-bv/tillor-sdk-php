<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TaskViewWithRelations_definitionMember1, TaskViewWithRelations_definitionMember2
*/
class TaskViewWithRelations_definition implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var TaskViewWithRelations_definitionMember1|null $taskViewWithRelations_definitionMember1 Composed type representation for type TaskViewWithRelations_definitionMember1
    */
    private ?TaskViewWithRelations_definitionMember1 $taskViewWithRelations_definitionMember1 = null;
    
    /**
     * @var TaskViewWithRelations_definitionMember2|null $taskViewWithRelations_definitionMember2 Composed type representation for type TaskViewWithRelations_definitionMember2
    */
    private ?TaskViewWithRelations_definitionMember2 $taskViewWithRelations_definitionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskViewWithRelations_definition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskViewWithRelations_definition {
        $result = new TaskViewWithRelations_definition();
        $result->setTaskViewWithRelationsDefinitionMember1(new TaskViewWithRelations_definitionMember1());
        $result->setTaskViewWithRelationsDefinitionMember2(new TaskViewWithRelations_definitionMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskViewWithRelationsDefinitionMember1() !== null || $this->getTaskViewWithRelationsDefinitionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskViewWithRelationsDefinitionMember1(), $this->getTaskViewWithRelationsDefinitionMember2());
        }
        return [];
    }

    /**
     * Gets the TaskViewWithRelations_definitionMember1 property value. Composed type representation for type TaskViewWithRelations_definitionMember1
     * @return TaskViewWithRelations_definitionMember1|null
    */
    public function getTaskViewWithRelationsDefinitionMember1(): ?TaskViewWithRelations_definitionMember1 {
        return $this->taskViewWithRelations_definitionMember1;
    }

    /**
     * Gets the TaskViewWithRelations_definitionMember2 property value. Composed type representation for type TaskViewWithRelations_definitionMember2
     * @return TaskViewWithRelations_definitionMember2|null
    */
    public function getTaskViewWithRelationsDefinitionMember2(): ?TaskViewWithRelations_definitionMember2 {
        return $this->taskViewWithRelations_definitionMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTaskViewWithRelationsDefinitionMember1(), $this->getTaskViewWithRelationsDefinitionMember2());
    }

    /**
     * Sets the TaskViewWithRelations_definitionMember1 property value. Composed type representation for type TaskViewWithRelations_definitionMember1
     * @param TaskViewWithRelations_definitionMember1|null $value Value to set for the TaskViewWithRelations_definitionMember1 property.
    */
    public function setTaskViewWithRelationsDefinitionMember1(?TaskViewWithRelations_definitionMember1 $value): void {
        $this->taskViewWithRelations_definitionMember1 = $value;
    }

    /**
     * Sets the TaskViewWithRelations_definitionMember2 property value. Composed type representation for type TaskViewWithRelations_definitionMember2
     * @param TaskViewWithRelations_definitionMember2|null $value Value to set for the TaskViewWithRelations_definitionMember2 property.
    */
    public function setTaskViewWithRelationsDefinitionMember2(?TaskViewWithRelations_definitionMember2 $value): void {
        $this->taskViewWithRelations_definitionMember2 = $value;
    }

}
