<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PrintQueueJobWithRelations_task_metadataMember1, PrintQueueJobWithRelations_task_metadataMember2
*/
class PrintQueueJobWithRelations_task_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PrintQueueJobWithRelations_task_metadataMember1|null $printQueueJobWithRelations_task_metadataMember1 Composed type representation for type PrintQueueJobWithRelations_task_metadataMember1
    */
    private ?PrintQueueJobWithRelations_task_metadataMember1 $printQueueJobWithRelations_task_metadataMember1 = null;
    
    /**
     * @var PrintQueueJobWithRelations_task_metadataMember2|null $printQueueJobWithRelations_task_metadataMember2 Composed type representation for type PrintQueueJobWithRelations_task_metadataMember2
    */
    private ?PrintQueueJobWithRelations_task_metadataMember2 $printQueueJobWithRelations_task_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintQueueJobWithRelations_task_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintQueueJobWithRelations_task_metadata {
        $result = new PrintQueueJobWithRelations_task_metadata();
        $result->setPrintQueueJobWithRelationsTaskMetadataMember1(new PrintQueueJobWithRelations_task_metadataMember1());
        $result->setPrintQueueJobWithRelationsTaskMetadataMember2(new PrintQueueJobWithRelations_task_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPrintQueueJobWithRelationsTaskMetadataMember1() !== null || $this->getPrintQueueJobWithRelationsTaskMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPrintQueueJobWithRelationsTaskMetadataMember1(), $this->getPrintQueueJobWithRelationsTaskMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the PrintQueueJobWithRelations_task_metadataMember1 property value. Composed type representation for type PrintQueueJobWithRelations_task_metadataMember1
     * @return PrintQueueJobWithRelations_task_metadataMember1|null
    */
    public function getPrintQueueJobWithRelationsTaskMetadataMember1(): ?PrintQueueJobWithRelations_task_metadataMember1 {
        return $this->printQueueJobWithRelations_task_metadataMember1;
    }

    /**
     * Gets the PrintQueueJobWithRelations_task_metadataMember2 property value. Composed type representation for type PrintQueueJobWithRelations_task_metadataMember2
     * @return PrintQueueJobWithRelations_task_metadataMember2|null
    */
    public function getPrintQueueJobWithRelationsTaskMetadataMember2(): ?PrintQueueJobWithRelations_task_metadataMember2 {
        return $this->printQueueJobWithRelations_task_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPrintQueueJobWithRelationsTaskMetadataMember1(), $this->getPrintQueueJobWithRelationsTaskMetadataMember2());
    }

    /**
     * Sets the PrintQueueJobWithRelations_task_metadataMember1 property value. Composed type representation for type PrintQueueJobWithRelations_task_metadataMember1
     * @param PrintQueueJobWithRelations_task_metadataMember1|null $value Value to set for the PrintQueueJobWithRelations_task_metadataMember1 property.
    */
    public function setPrintQueueJobWithRelationsTaskMetadataMember1(?PrintQueueJobWithRelations_task_metadataMember1 $value): void {
        $this->printQueueJobWithRelations_task_metadataMember1 = $value;
    }

    /**
     * Sets the PrintQueueJobWithRelations_task_metadataMember2 property value. Composed type representation for type PrintQueueJobWithRelations_task_metadataMember2
     * @param PrintQueueJobWithRelations_task_metadataMember2|null $value Value to set for the PrintQueueJobWithRelations_task_metadataMember2 property.
    */
    public function setPrintQueueJobWithRelationsTaskMetadataMember2(?PrintQueueJobWithRelations_task_metadataMember2 $value): void {
        $this->printQueueJobWithRelations_task_metadataMember2 = $value;
    }

}
