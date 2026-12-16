<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Import;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ImportPostRequestBody_rows_noteMember1, string
*/
class ImportPostRequestBody_rows_note implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ImportPostRequestBody_rows_noteMember1|null $importPostRequestBody_rows_noteMember1 Composed type representation for type ImportPostRequestBody_rows_noteMember1
    */
    private ?ImportPostRequestBody_rows_noteMember1 $importPostRequestBody_rows_noteMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ImportPostRequestBody_rows_note
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ImportPostRequestBody_rows_note {
        $result = new ImportPostRequestBody_rows_note();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setImportPostRequestBodyRowsNoteMember1(new ImportPostRequestBody_rows_noteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getImportPostRequestBodyRowsNoteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getImportPostRequestBodyRowsNoteMember1());
        }
        return [];
    }

    /**
     * Gets the importPostRequestBody_rows_noteMember1 property value. Composed type representation for type ImportPostRequestBody_rows_noteMember1
     * @return ImportPostRequestBody_rows_noteMember1|null
    */
    public function getImportPostRequestBodyRowsNoteMember1(): ?ImportPostRequestBody_rows_noteMember1 {
        return $this->importPostRequestBody_rows_noteMember1;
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
            $writer->writeObjectValue(null, $this->getImportPostRequestBodyRowsNoteMember1());
        }
    }

    /**
     * Sets the importPostRequestBody_rows_noteMember1 property value. Composed type representation for type ImportPostRequestBody_rows_noteMember1
     * @param ImportPostRequestBody_rows_noteMember1|null $value Value to set for the importPostRequestBody_rows_noteMember1 property.
    */
    public function setImportPostRequestBodyRowsNoteMember1(?ImportPostRequestBody_rows_noteMember1 $value): void {
        $this->importPostRequestBody_rows_noteMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
