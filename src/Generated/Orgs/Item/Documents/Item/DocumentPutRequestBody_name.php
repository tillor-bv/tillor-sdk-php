<?php

namespace Tillor\Generated\Orgs\Item\Documents\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DocumentPutRequestBody_nameMember1, string
*/
class DocumentPutRequestBody_name implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DocumentPutRequestBody_nameMember1|null $documentPutRequestBody_nameMember1 Composed type representation for type DocumentPutRequestBody_nameMember1
    */
    private ?DocumentPutRequestBody_nameMember1 $documentPutRequestBody_nameMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DocumentPutRequestBody_name
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DocumentPutRequestBody_name {
        $result = new DocumentPutRequestBody_name();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setDocumentPutRequestBodyNameMember1(new DocumentPutRequestBody_nameMember1());
        }
        return $result;
    }

    /**
     * Gets the DocumentPutRequestBody_nameMember1 property value. Composed type representation for type DocumentPutRequestBody_nameMember1
     * @return DocumentPutRequestBody_nameMember1|null
    */
    public function getDocumentPutRequestBodyNameMember1(): ?DocumentPutRequestBody_nameMember1 {
        return $this->documentPutRequestBody_nameMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDocumentPutRequestBodyNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDocumentPutRequestBodyNameMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getDocumentPutRequestBodyNameMember1());
        }
    }

    /**
     * Sets the DocumentPutRequestBody_nameMember1 property value. Composed type representation for type DocumentPutRequestBody_nameMember1
     * @param DocumentPutRequestBody_nameMember1|null $value Value to set for the DocumentPutRequestBody_nameMember1 property.
    */
    public function setDocumentPutRequestBodyNameMember1(?DocumentPutRequestBody_nameMember1 $value): void {
        $this->documentPutRequestBody_nameMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
