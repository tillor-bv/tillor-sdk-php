<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TaskWithRelationsForGetTaskById_metadataMember1, TaskWithRelationsForGetTaskById_metadataMember2
*/
class TaskWithRelationsForGetTaskById_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var TaskWithRelationsForGetTaskById_metadataMember1|null $taskWithRelationsForGetTaskById_metadataMember1 Composed type representation for type TaskWithRelationsForGetTaskById_metadataMember1
    */
    private ?TaskWithRelationsForGetTaskById_metadataMember1 $taskWithRelationsForGetTaskById_metadataMember1 = null;
    
    /**
     * @var TaskWithRelationsForGetTaskById_metadataMember2|null $taskWithRelationsForGetTaskById_metadataMember2 Composed type representation for type TaskWithRelationsForGetTaskById_metadataMember2
    */
    private ?TaskWithRelationsForGetTaskById_metadataMember2 $taskWithRelationsForGetTaskById_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskWithRelationsForGetTaskById_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskWithRelationsForGetTaskById_metadata {
        $result = new TaskWithRelationsForGetTaskById_metadata();
        $result->setTaskWithRelationsForGetTaskByIdMetadataMember1(new TaskWithRelationsForGetTaskById_metadataMember1());
        $result->setTaskWithRelationsForGetTaskByIdMetadataMember2(new TaskWithRelationsForGetTaskById_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskWithRelationsForGetTaskByIdMetadataMember1() !== null || $this->getTaskWithRelationsForGetTaskByIdMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskWithRelationsForGetTaskByIdMetadataMember1(), $this->getTaskWithRelationsForGetTaskByIdMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the TaskWithRelationsForGetTaskById_metadataMember1 property value. Composed type representation for type TaskWithRelationsForGetTaskById_metadataMember1
     * @return TaskWithRelationsForGetTaskById_metadataMember1|null
    */
    public function getTaskWithRelationsForGetTaskByIdMetadataMember1(): ?TaskWithRelationsForGetTaskById_metadataMember1 {
        return $this->taskWithRelationsForGetTaskById_metadataMember1;
    }

    /**
     * Gets the TaskWithRelationsForGetTaskById_metadataMember2 property value. Composed type representation for type TaskWithRelationsForGetTaskById_metadataMember2
     * @return TaskWithRelationsForGetTaskById_metadataMember2|null
    */
    public function getTaskWithRelationsForGetTaskByIdMetadataMember2(): ?TaskWithRelationsForGetTaskById_metadataMember2 {
        return $this->taskWithRelationsForGetTaskById_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTaskWithRelationsForGetTaskByIdMetadataMember1(), $this->getTaskWithRelationsForGetTaskByIdMetadataMember2());
    }

    /**
     * Sets the TaskWithRelationsForGetTaskById_metadataMember1 property value. Composed type representation for type TaskWithRelationsForGetTaskById_metadataMember1
     * @param TaskWithRelationsForGetTaskById_metadataMember1|null $value Value to set for the TaskWithRelationsForGetTaskById_metadataMember1 property.
    */
    public function setTaskWithRelationsForGetTaskByIdMetadataMember1(?TaskWithRelationsForGetTaskById_metadataMember1 $value): void {
        $this->taskWithRelationsForGetTaskById_metadataMember1 = $value;
    }

    /**
     * Sets the TaskWithRelationsForGetTaskById_metadataMember2 property value. Composed type representation for type TaskWithRelationsForGetTaskById_metadataMember2
     * @param TaskWithRelationsForGetTaskById_metadataMember2|null $value Value to set for the TaskWithRelationsForGetTaskById_metadataMember2 property.
    */
    public function setTaskWithRelationsForGetTaskByIdMetadataMember2(?TaskWithRelationsForGetTaskById_metadataMember2 $value): void {
        $this->taskWithRelationsForGetTaskById_metadataMember2 = $value;
    }

}
