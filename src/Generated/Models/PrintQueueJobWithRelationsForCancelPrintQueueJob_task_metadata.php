<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1, PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2
*/
class PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1|null $printQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1 Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1
    */
    private ?PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1 $printQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1 = null;
    
    /**
     * @var PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2|null $printQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2 Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2
    */
    private ?PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2 $printQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadata {
        $result = new PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadata();
        $result->setPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember1(new PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1());
        $result->setPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember2(new PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember1() !== null || $this->getPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember1(), $this->getPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1 property value. Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1
     * @return PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1|null
    */
    public function getPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember1(): ?PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1 {
        return $this->printQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1;
    }

    /**
     * Gets the PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2 property value. Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2
     * @return PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2|null
    */
    public function getPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember2(): ?PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2 {
        return $this->printQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember1(), $this->getPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember2());
    }

    /**
     * Sets the PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1 property value. Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1
     * @param PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1|null $value Value to set for the PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1 property.
    */
    public function setPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember1(?PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1 $value): void {
        $this->printQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember1 = $value;
    }

    /**
     * Sets the PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2 property value. Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2
     * @param PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2|null $value Value to set for the PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2 property.
    */
    public function setPrintQueueJobWithRelationsForCancelPrintQueueJobTaskMetadataMember2(?PrintQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2 $value): void {
        $this->printQueueJobWithRelationsForCancelPrintQueueJob_task_metadataMember2 = $value;
    }

}
