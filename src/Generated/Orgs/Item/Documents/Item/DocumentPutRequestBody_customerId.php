<?php

namespace Tillor\Generated\Orgs\Item\Documents\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DocumentPutRequestBody_customerIdMember1, string
*/
class DocumentPutRequestBody_customerId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DocumentPutRequestBody_customerIdMember1|null $documentPutRequestBody_customerIdMember1 Composed type representation for type DocumentPutRequestBody_customerIdMember1
    */
    private ?DocumentPutRequestBody_customerIdMember1 $documentPutRequestBody_customerIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DocumentPutRequestBody_customerId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DocumentPutRequestBody_customerId {
        $result = new DocumentPutRequestBody_customerId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setDocumentPutRequestBodyCustomerIdMember1(new DocumentPutRequestBody_customerIdMember1());
        }
        return $result;
    }

    /**
     * Gets the DocumentPutRequestBody_customerIdMember1 property value. Composed type representation for type DocumentPutRequestBody_customerIdMember1
     * @return DocumentPutRequestBody_customerIdMember1|null
    */
    public function getDocumentPutRequestBodyCustomerIdMember1(): ?DocumentPutRequestBody_customerIdMember1 {
        return $this->documentPutRequestBody_customerIdMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDocumentPutRequestBodyCustomerIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDocumentPutRequestBodyCustomerIdMember1());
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
            $writer->writeObjectValue(null, $this->getDocumentPutRequestBodyCustomerIdMember1());
        }
    }

    /**
     * Sets the DocumentPutRequestBody_customerIdMember1 property value. Composed type representation for type DocumentPutRequestBody_customerIdMember1
     * @param DocumentPutRequestBody_customerIdMember1|null $value Value to set for the DocumentPutRequestBody_customerIdMember1 property.
    */
    public function setDocumentPutRequestBodyCustomerIdMember1(?DocumentPutRequestBody_customerIdMember1 $value): void {
        $this->documentPutRequestBody_customerIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
