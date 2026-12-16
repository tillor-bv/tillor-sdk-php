<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TaskWithRelations_metadataMember1, TaskWithRelations_metadataMember2
*/
class TaskWithRelations_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var TaskWithRelations_metadataMember1|null $taskWithRelations_metadataMember1 Composed type representation for type TaskWithRelations_metadataMember1
    */
    private ?TaskWithRelations_metadataMember1 $taskWithRelations_metadataMember1 = null;
    
    /**
     * @var TaskWithRelations_metadataMember2|null $taskWithRelations_metadataMember2 Composed type representation for type TaskWithRelations_metadataMember2
    */
    private ?TaskWithRelations_metadataMember2 $taskWithRelations_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskWithRelations_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskWithRelations_metadata {
        $result = new TaskWithRelations_metadata();
        $result->setTaskWithRelationsMetadataMember1(new TaskWithRelations_metadataMember1());
        $result->setTaskWithRelationsMetadataMember2(new TaskWithRelations_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTaskWithRelationsMetadataMember1() !== null || $this->getTaskWithRelationsMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTaskWithRelationsMetadataMember1(), $this->getTaskWithRelationsMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the TaskWithRelations_metadataMember1 property value. Composed type representation for type TaskWithRelations_metadataMember1
     * @return TaskWithRelations_metadataMember1|null
    */
    public function getTaskWithRelationsMetadataMember1(): ?TaskWithRelations_metadataMember1 {
        return $this->taskWithRelations_metadataMember1;
    }

    /**
     * Gets the TaskWithRelations_metadataMember2 property value. Composed type representation for type TaskWithRelations_metadataMember2
     * @return TaskWithRelations_metadataMember2|null
    */
    public function getTaskWithRelationsMetadataMember2(): ?TaskWithRelations_metadataMember2 {
        return $this->taskWithRelations_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTaskWithRelationsMetadataMember1(), $this->getTaskWithRelationsMetadataMember2());
    }

    /**
     * Sets the TaskWithRelations_metadataMember1 property value. Composed type representation for type TaskWithRelations_metadataMember1
     * @param TaskWithRelations_metadataMember1|null $value Value to set for the TaskWithRelations_metadataMember1 property.
    */
    public function setTaskWithRelationsMetadataMember1(?TaskWithRelations_metadataMember1 $value): void {
        $this->taskWithRelations_metadataMember1 = $value;
    }

    /**
     * Sets the TaskWithRelations_metadataMember2 property value. Composed type representation for type TaskWithRelations_metadataMember2
     * @param TaskWithRelations_metadataMember2|null $value Value to set for the TaskWithRelations_metadataMember2 property.
    */
    public function setTaskWithRelationsMetadataMember2(?TaskWithRelations_metadataMember2 $value): void {
        $this->taskWithRelations_metadataMember2 = $value;
    }

}
