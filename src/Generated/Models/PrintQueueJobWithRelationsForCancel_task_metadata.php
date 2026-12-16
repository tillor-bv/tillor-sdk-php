<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PrintQueueJobWithRelationsForCancel_task_metadataMember1, PrintQueueJobWithRelationsForCancel_task_metadataMember2
*/
class PrintQueueJobWithRelationsForCancel_task_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PrintQueueJobWithRelationsForCancel_task_metadataMember1|null $printQueueJobWithRelationsForCancel_task_metadataMember1 Composed type representation for type PrintQueueJobWithRelationsForCancel_task_metadataMember1
    */
    private ?PrintQueueJobWithRelationsForCancel_task_metadataMember1 $printQueueJobWithRelationsForCancel_task_metadataMember1 = null;
    
    /**
     * @var PrintQueueJobWithRelationsForCancel_task_metadataMember2|null $printQueueJobWithRelationsForCancel_task_metadataMember2 Composed type representation for type PrintQueueJobWithRelationsForCancel_task_metadataMember2
    */
    private ?PrintQueueJobWithRelationsForCancel_task_metadataMember2 $printQueueJobWithRelationsForCancel_task_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintQueueJobWithRelationsForCancel_task_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintQueueJobWithRelationsForCancel_task_metadata {
        $result = new PrintQueueJobWithRelationsForCancel_task_metadata();
        $result->setPrintQueueJobWithRelationsForCancelTaskMetadataMember1(new PrintQueueJobWithRelationsForCancel_task_metadataMember1());
        $result->setPrintQueueJobWithRelationsForCancelTaskMetadataMember2(new PrintQueueJobWithRelationsForCancel_task_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPrintQueueJobWithRelationsForCancelTaskMetadataMember1() !== null || $this->getPrintQueueJobWithRelationsForCancelTaskMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPrintQueueJobWithRelationsForCancelTaskMetadataMember1(), $this->getPrintQueueJobWithRelationsForCancelTaskMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the PrintQueueJobWithRelationsForCancel_task_metadataMember1 property value. Composed type representation for type PrintQueueJobWithRelationsForCancel_task_metadataMember1
     * @return PrintQueueJobWithRelationsForCancel_task_metadataMember1|null
    */
    public function getPrintQueueJobWithRelationsForCancelTaskMetadataMember1(): ?PrintQueueJobWithRelationsForCancel_task_metadataMember1 {
        return $this->printQueueJobWithRelationsForCancel_task_metadataMember1;
    }

    /**
     * Gets the PrintQueueJobWithRelationsForCancel_task_metadataMember2 property value. Composed type representation for type PrintQueueJobWithRelationsForCancel_task_metadataMember2
     * @return PrintQueueJobWithRelationsForCancel_task_metadataMember2|null
    */
    public function getPrintQueueJobWithRelationsForCancelTaskMetadataMember2(): ?PrintQueueJobWithRelationsForCancel_task_metadataMember2 {
        return $this->printQueueJobWithRelationsForCancel_task_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPrintQueueJobWithRelationsForCancelTaskMetadataMember1(), $this->getPrintQueueJobWithRelationsForCancelTaskMetadataMember2());
    }

    /**
     * Sets the PrintQueueJobWithRelationsForCancel_task_metadataMember1 property value. Composed type representation for type PrintQueueJobWithRelationsForCancel_task_metadataMember1
     * @param PrintQueueJobWithRelationsForCancel_task_metadataMember1|null $value Value to set for the PrintQueueJobWithRelationsForCancel_task_metadataMember1 property.
    */
    public function setPrintQueueJobWithRelationsForCancelTaskMetadataMember1(?PrintQueueJobWithRelationsForCancel_task_metadataMember1 $value): void {
        $this->printQueueJobWithRelationsForCancel_task_metadataMember1 = $value;
    }

    /**
     * Sets the PrintQueueJobWithRelationsForCancel_task_metadataMember2 property value. Composed type representation for type PrintQueueJobWithRelationsForCancel_task_metadataMember2
     * @param PrintQueueJobWithRelationsForCancel_task_metadataMember2|null $value Value to set for the PrintQueueJobWithRelationsForCancel_task_metadataMember2 property.
    */
    public function setPrintQueueJobWithRelationsForCancelTaskMetadataMember2(?PrintQueueJobWithRelationsForCancel_task_metadataMember2 $value): void {
        $this->printQueueJobWithRelationsForCancel_task_metadataMember2 = $value;
    }

}
