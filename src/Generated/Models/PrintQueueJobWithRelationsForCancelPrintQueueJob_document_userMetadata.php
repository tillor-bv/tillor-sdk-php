<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1, PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2
*/
class PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1|null $printQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1 Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1
    */
    private ?PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1 $printQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1 = null;
    
    /**
     * @var PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2|null $printQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2 Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2
    */
    private ?PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2 $printQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadata {
        $result = new PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadata();
        $result->setPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember1(new PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1());
        $result->setPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember2(new PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember1() !== null || $this->getPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember1(), $this->getPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1 property value. Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1
     * @return PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1|null
    */
    public function getPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember1(): ?PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1 {
        return $this->printQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1;
    }

    /**
     * Gets the PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2 property value. Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2
     * @return PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2|null
    */
    public function getPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember2(): ?PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2 {
        return $this->printQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember1(), $this->getPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember2());
    }

    /**
     * Sets the PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1 property value. Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1
     * @param PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1|null $value Value to set for the PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1 property.
    */
    public function setPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember1(?PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1 $value): void {
        $this->printQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember1 = $value;
    }

    /**
     * Sets the PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2 property value. Composed type representation for type PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2
     * @param PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2|null $value Value to set for the PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2 property.
    */
    public function setPrintQueueJobWithRelationsForCancelPrintQueueJobDocumentUserMetadataMember2(?PrintQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2 $value): void {
        $this->printQueueJobWithRelationsForCancelPrintQueueJob_document_userMetadataMember2 = $value;
    }

}
