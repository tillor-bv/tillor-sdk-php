<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PrintQueueJobWithRelationsForCancel_document_userMetadataMember1, PrintQueueJobWithRelationsForCancel_document_userMetadataMember2
*/
class PrintQueueJobWithRelationsForCancel_document_userMetadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PrintQueueJobWithRelationsForCancel_document_userMetadataMember1|null $printQueueJobWithRelationsForCancel_document_userMetadataMember1 Composed type representation for type PrintQueueJobWithRelationsForCancel_document_userMetadataMember1
    */
    private ?PrintQueueJobWithRelationsForCancel_document_userMetadataMember1 $printQueueJobWithRelationsForCancel_document_userMetadataMember1 = null;
    
    /**
     * @var PrintQueueJobWithRelationsForCancel_document_userMetadataMember2|null $printQueueJobWithRelationsForCancel_document_userMetadataMember2 Composed type representation for type PrintQueueJobWithRelationsForCancel_document_userMetadataMember2
    */
    private ?PrintQueueJobWithRelationsForCancel_document_userMetadataMember2 $printQueueJobWithRelationsForCancel_document_userMetadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintQueueJobWithRelationsForCancel_document_userMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintQueueJobWithRelationsForCancel_document_userMetadata {
        $result = new PrintQueueJobWithRelationsForCancel_document_userMetadata();
        $result->setPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember1(new PrintQueueJobWithRelationsForCancel_document_userMetadataMember1());
        $result->setPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember2(new PrintQueueJobWithRelationsForCancel_document_userMetadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember1() !== null || $this->getPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember1(), $this->getPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the PrintQueueJobWithRelationsForCancel_document_userMetadataMember1 property value. Composed type representation for type PrintQueueJobWithRelationsForCancel_document_userMetadataMember1
     * @return PrintQueueJobWithRelationsForCancel_document_userMetadataMember1|null
    */
    public function getPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember1(): ?PrintQueueJobWithRelationsForCancel_document_userMetadataMember1 {
        return $this->printQueueJobWithRelationsForCancel_document_userMetadataMember1;
    }

    /**
     * Gets the PrintQueueJobWithRelationsForCancel_document_userMetadataMember2 property value. Composed type representation for type PrintQueueJobWithRelationsForCancel_document_userMetadataMember2
     * @return PrintQueueJobWithRelationsForCancel_document_userMetadataMember2|null
    */
    public function getPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember2(): ?PrintQueueJobWithRelationsForCancel_document_userMetadataMember2 {
        return $this->printQueueJobWithRelationsForCancel_document_userMetadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember1(), $this->getPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember2());
    }

    /**
     * Sets the PrintQueueJobWithRelationsForCancel_document_userMetadataMember1 property value. Composed type representation for type PrintQueueJobWithRelationsForCancel_document_userMetadataMember1
     * @param PrintQueueJobWithRelationsForCancel_document_userMetadataMember1|null $value Value to set for the PrintQueueJobWithRelationsForCancel_document_userMetadataMember1 property.
    */
    public function setPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember1(?PrintQueueJobWithRelationsForCancel_document_userMetadataMember1 $value): void {
        $this->printQueueJobWithRelationsForCancel_document_userMetadataMember1 = $value;
    }

    /**
     * Sets the PrintQueueJobWithRelationsForCancel_document_userMetadataMember2 property value. Composed type representation for type PrintQueueJobWithRelationsForCancel_document_userMetadataMember2
     * @param PrintQueueJobWithRelationsForCancel_document_userMetadataMember2|null $value Value to set for the PrintQueueJobWithRelationsForCancel_document_userMetadataMember2 property.
    */
    public function setPrintQueueJobWithRelationsForCancelDocumentUserMetadataMember2(?PrintQueueJobWithRelationsForCancel_document_userMetadataMember2 $value): void {
        $this->printQueueJobWithRelationsForCancel_document_userMetadataMember2 = $value;
    }

}
