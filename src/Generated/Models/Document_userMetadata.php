<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Document_userMetadataMember1, Document_userMetadataMember2
*/
class Document_userMetadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Document_userMetadataMember1|null $document_userMetadataMember1 Composed type representation for type Document_userMetadataMember1
    */
    private ?Document_userMetadataMember1 $document_userMetadataMember1 = null;
    
    /**
     * @var Document_userMetadataMember2|null $document_userMetadataMember2 Composed type representation for type Document_userMetadataMember2
    */
    private ?Document_userMetadataMember2 $document_userMetadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Document_userMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Document_userMetadata {
        $result = new Document_userMetadata();
        $result->setDocumentUserMetadataMember1(new Document_userMetadataMember1());
        $result->setDocumentUserMetadataMember2(new Document_userMetadataMember2());
        return $result;
    }

    /**
     * Gets the Document_userMetadataMember1 property value. Composed type representation for type Document_userMetadataMember1
     * @return Document_userMetadataMember1|null
    */
    public function getDocumentUserMetadataMember1(): ?Document_userMetadataMember1 {
        return $this->document_userMetadataMember1;
    }

    /**
     * Gets the Document_userMetadataMember2 property value. Composed type representation for type Document_userMetadataMember2
     * @return Document_userMetadataMember2|null
    */
    public function getDocumentUserMetadataMember2(): ?Document_userMetadataMember2 {
        return $this->document_userMetadataMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDocumentUserMetadataMember1() !== null || $this->getDocumentUserMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDocumentUserMetadataMember1(), $this->getDocumentUserMetadataMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDocumentUserMetadataMember1(), $this->getDocumentUserMetadataMember2());
    }

    /**
     * Sets the Document_userMetadataMember1 property value. Composed type representation for type Document_userMetadataMember1
     * @param Document_userMetadataMember1|null $value Value to set for the Document_userMetadataMember1 property.
    */
    public function setDocumentUserMetadataMember1(?Document_userMetadataMember1 $value): void {
        $this->document_userMetadataMember1 = $value;
    }

    /**
     * Sets the Document_userMetadataMember2 property value. Composed type representation for type Document_userMetadataMember2
     * @param Document_userMetadataMember2|null $value Value to set for the Document_userMetadataMember2 property.
    */
    public function setDocumentUserMetadataMember2(?Document_userMetadataMember2 $value): void {
        $this->document_userMetadataMember2 = $value;
    }

}
