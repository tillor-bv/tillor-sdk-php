<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DocumentWithRelations_userMetadataMember1, DocumentWithRelations_userMetadataMember2
*/
class DocumentWithRelations_userMetadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DocumentWithRelations_userMetadataMember1|null $documentWithRelations_userMetadataMember1 Composed type representation for type DocumentWithRelations_userMetadataMember1
    */
    private ?DocumentWithRelations_userMetadataMember1 $documentWithRelations_userMetadataMember1 = null;
    
    /**
     * @var DocumentWithRelations_userMetadataMember2|null $documentWithRelations_userMetadataMember2 Composed type representation for type DocumentWithRelations_userMetadataMember2
    */
    private ?DocumentWithRelations_userMetadataMember2 $documentWithRelations_userMetadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DocumentWithRelations_userMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DocumentWithRelations_userMetadata {
        $result = new DocumentWithRelations_userMetadata();
        $result->setDocumentWithRelationsUserMetadataMember1(new DocumentWithRelations_userMetadataMember1());
        $result->setDocumentWithRelationsUserMetadataMember2(new DocumentWithRelations_userMetadataMember2());
        return $result;
    }

    /**
     * Gets the DocumentWithRelations_userMetadataMember1 property value. Composed type representation for type DocumentWithRelations_userMetadataMember1
     * @return DocumentWithRelations_userMetadataMember1|null
    */
    public function getDocumentWithRelationsUserMetadataMember1(): ?DocumentWithRelations_userMetadataMember1 {
        return $this->documentWithRelations_userMetadataMember1;
    }

    /**
     * Gets the DocumentWithRelations_userMetadataMember2 property value. Composed type representation for type DocumentWithRelations_userMetadataMember2
     * @return DocumentWithRelations_userMetadataMember2|null
    */
    public function getDocumentWithRelationsUserMetadataMember2(): ?DocumentWithRelations_userMetadataMember2 {
        return $this->documentWithRelations_userMetadataMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDocumentWithRelationsUserMetadataMember1() !== null || $this->getDocumentWithRelationsUserMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDocumentWithRelationsUserMetadataMember1(), $this->getDocumentWithRelationsUserMetadataMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDocumentWithRelationsUserMetadataMember1(), $this->getDocumentWithRelationsUserMetadataMember2());
    }

    /**
     * Sets the DocumentWithRelations_userMetadataMember1 property value. Composed type representation for type DocumentWithRelations_userMetadataMember1
     * @param DocumentWithRelations_userMetadataMember1|null $value Value to set for the DocumentWithRelations_userMetadataMember1 property.
    */
    public function setDocumentWithRelationsUserMetadataMember1(?DocumentWithRelations_userMetadataMember1 $value): void {
        $this->documentWithRelations_userMetadataMember1 = $value;
    }

    /**
     * Sets the DocumentWithRelations_userMetadataMember2 property value. Composed type representation for type DocumentWithRelations_userMetadataMember2
     * @param DocumentWithRelations_userMetadataMember2|null $value Value to set for the DocumentWithRelations_userMetadataMember2 property.
    */
    public function setDocumentWithRelationsUserMetadataMember2(?DocumentWithRelations_userMetadataMember2 $value): void {
        $this->documentWithRelations_userMetadataMember2 = $value;
    }

}
