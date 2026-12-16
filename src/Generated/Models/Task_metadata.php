<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Task_metadataMember1, Task_metadataMember2
*/
class Task_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Task_metadataMember1|null $task_metadataMember1 Composed type representation for type Task_metadataMember1
    */
    private ?Task_metadataMember1 $task_metadataMember1 = null;
    
    /**
     * @var Task_metadataMember2|null $task_metadataMember2 Composed type representation for type Task_metadataMember2
    */
    private ?Task_metadataMember2 $task_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Task_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Task_metadata {
        $result = new Task_metadata();
        $result->setTaskMetadataMember1(new Task_metadataMember1());
        $result->setTaskMetadataMember2(new Task_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskMetadataMember1() !== null || $this->getTaskMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskMetadataMember1(), $this->getTaskMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the Task_metadataMember1 property value. Composed type representation for type Task_metadataMember1
     * @return Task_metadataMember1|null
    */
    public function getTaskMetadataMember1(): ?Task_metadataMember1 {
        return $this->task_metadataMember1;
    }

    /**
     * Gets the Task_metadataMember2 property value. Composed type representation for type Task_metadataMember2
     * @return Task_metadataMember2|null
    */
    public function getTaskMetadataMember2(): ?Task_metadataMember2 {
        return $this->task_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTaskMetadataMember1(), $this->getTaskMetadataMember2());
    }

    /**
     * Sets the Task_metadataMember1 property value. Composed type representation for type Task_metadataMember1
     * @param Task_metadataMember1|null $value Value to set for the Task_metadataMember1 property.
    */
    public function setTaskMetadataMember1(?Task_metadataMember1 $value): void {
        $this->task_metadataMember1 = $value;
    }

    /**
     * Sets the Task_metadataMember2 property value. Composed type representation for type Task_metadataMember2
     * @param Task_metadataMember2|null $value Value to set for the Task_metadataMember2 property.
    */
    public function setTaskMetadataMember2(?Task_metadataMember2 $value): void {
        $this->task_metadataMember2 = $value;
    }

}
