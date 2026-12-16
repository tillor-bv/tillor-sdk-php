<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TaskView_definitionMember1, TaskView_definitionMember2
*/
class TaskView_definition implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var TaskView_definitionMember1|null $taskView_definitionMember1 Composed type representation for type TaskView_definitionMember1
    */
    private ?TaskView_definitionMember1 $taskView_definitionMember1 = null;
    
    /**
     * @var TaskView_definitionMember2|null $taskView_definitionMember2 Composed type representation for type TaskView_definitionMember2
    */
    private ?TaskView_definitionMember2 $taskView_definitionMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskView_definition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskView_definition {
        $result = new TaskView_definition();
        $result->setTaskViewDefinitionMember1(new TaskView_definitionMember1());
        $result->setTaskViewDefinitionMember2(new TaskView_definitionMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskViewDefinitionMember1() !== null || $this->getTaskViewDefinitionMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskViewDefinitionMember1(), $this->getTaskViewDefinitionMember2());
        }
        return [];
    }

    /**
     * Gets the TaskView_definitionMember1 property value. Composed type representation for type TaskView_definitionMember1
     * @return TaskView_definitionMember1|null
    */
    public function getTaskViewDefinitionMember1(): ?TaskView_definitionMember1 {
        return $this->taskView_definitionMember1;
    }

    /**
     * Gets the TaskView_definitionMember2 property value. Composed type representation for type TaskView_definitionMember2
     * @return TaskView_definitionMember2|null
    */
    public function getTaskViewDefinitionMember2(): ?TaskView_definitionMember2 {
        return $this->taskView_definitionMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTaskViewDefinitionMember1(), $this->getTaskViewDefinitionMember2());
    }

    /**
     * Sets the TaskView_definitionMember1 property value. Composed type representation for type TaskView_definitionMember1
     * @param TaskView_definitionMember1|null $value Value to set for the TaskView_definitionMember1 property.
    */
    public function setTaskViewDefinitionMember1(?TaskView_definitionMember1 $value): void {
        $this->taskView_definitionMember1 = $value;
    }

    /**
     * Sets the TaskView_definitionMember2 property value. Composed type representation for type TaskView_definitionMember2
     * @param TaskView_definitionMember2|null $value Value to set for the TaskView_definitionMember2 property.
    */
    public function setTaskViewDefinitionMember2(?TaskView_definitionMember2 $value): void {
        $this->taskView_definitionMember2 = $value;
    }

}
