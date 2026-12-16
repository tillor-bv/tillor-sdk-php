<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PrintQueueJobWithRelations_document_userMetadataMember1, PrintQueueJobWithRelations_document_userMetadataMember2
*/
class PrintQueueJobWithRelations_document_userMetadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PrintQueueJobWithRelations_document_userMetadataMember1|null $printQueueJobWithRelations_document_userMetadataMember1 Composed type representation for type PrintQueueJobWithRelations_document_userMetadataMember1
    */
    private ?PrintQueueJobWithRelations_document_userMetadataMember1 $printQueueJobWithRelations_document_userMetadataMember1 = null;
    
    /**
     * @var PrintQueueJobWithRelations_document_userMetadataMember2|null $printQueueJobWithRelations_document_userMetadataMember2 Composed type representation for type PrintQueueJobWithRelations_document_userMetadataMember2
    */
    private ?PrintQueueJobWithRelations_document_userMetadataMember2 $printQueueJobWithRelations_document_userMetadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintQueueJobWithRelations_document_userMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintQueueJobWithRelations_document_userMetadata {
        $result = new PrintQueueJobWithRelations_document_userMetadata();
        $result->setPrintQueueJobWithRelationsDocumentUserMetadataMember1(new PrintQueueJobWithRelations_document_userMetadataMember1());
        $result->setPrintQueueJobWithRelationsDocumentUserMetadataMember2(new PrintQueueJobWithRelations_document_userMetadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPrintQueueJobWithRelationsDocumentUserMetadataMember1() !== null || $this->getPrintQueueJobWithRelationsDocumentUserMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPrintQueueJobWithRelationsDocumentUserMetadataMember1(), $this->getPrintQueueJobWithRelationsDocumentUserMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the PrintQueueJobWithRelations_document_userMetadataMember1 property value. Composed type representation for type PrintQueueJobWithRelations_document_userMetadataMember1
     * @return PrintQueueJobWithRelations_document_userMetadataMember1|null
    */
    public function getPrintQueueJobWithRelationsDocumentUserMetadataMember1(): ?PrintQueueJobWithRelations_document_userMetadataMember1 {
        return $this->printQueueJobWithRelations_document_userMetadataMember1;
    }

    /**
     * Gets the PrintQueueJobWithRelations_document_userMetadataMember2 property value. Composed type representation for type PrintQueueJobWithRelations_document_userMetadataMember2
     * @return PrintQueueJobWithRelations_document_userMetadataMember2|null
    */
    public function getPrintQueueJobWithRelationsDocumentUserMetadataMember2(): ?PrintQueueJobWithRelations_document_userMetadataMember2 {
        return $this->printQueueJobWithRelations_document_userMetadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPrintQueueJobWithRelationsDocumentUserMetadataMember1(), $this->getPrintQueueJobWithRelationsDocumentUserMetadataMember2());
    }

    /**
     * Sets the PrintQueueJobWithRelations_document_userMetadataMember1 property value. Composed type representation for type PrintQueueJobWithRelations_document_userMetadataMember1
     * @param PrintQueueJobWithRelations_document_userMetadataMember1|null $value Value to set for the PrintQueueJobWithRelations_document_userMetadataMember1 property.
    */
    public function setPrintQueueJobWithRelationsDocumentUserMetadataMember1(?PrintQueueJobWithRelations_document_userMetadataMember1 $value): void {
        $this->printQueueJobWithRelations_document_userMetadataMember1 = $value;
    }

    /**
     * Sets the PrintQueueJobWithRelations_document_userMetadataMember2 property value. Composed type representation for type PrintQueueJobWithRelations_document_userMetadataMember2
     * @param PrintQueueJobWithRelations_document_userMetadataMember2|null $value Value to set for the PrintQueueJobWithRelations_document_userMetadataMember2 property.
    */
    public function setPrintQueueJobWithRelationsDocumentUserMetadataMember2(?PrintQueueJobWithRelations_document_userMetadataMember2 $value): void {
        $this->printQueueJobWithRelations_document_userMetadataMember2 = $value;
    }

}
