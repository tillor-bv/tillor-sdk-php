<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Import\Preview;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PreviewPostRequestBody_rows_noteMember1, string
*/
class PreviewPostRequestBody_rows_note implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PreviewPostRequestBody_rows_noteMember1|null $previewPostRequestBody_rows_noteMember1 Composed type representation for type PreviewPostRequestBody_rows_noteMember1
    */
    private ?PreviewPostRequestBody_rows_noteMember1 $previewPostRequestBody_rows_noteMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewPostRequestBody_rows_note
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewPostRequestBody_rows_note {
        $result = new PreviewPostRequestBody_rows_note();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPreviewPostRequestBodyRowsNoteMember1(new PreviewPostRequestBody_rows_noteMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPreviewPostRequestBodyRowsNoteMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPreviewPostRequestBodyRowsNoteMember1());
        }
        return [];
    }

    /**
     * Gets the previewPostRequestBody_rows_noteMember1 property value. Composed type representation for type PreviewPostRequestBody_rows_noteMember1
     * @return PreviewPostRequestBody_rows_noteMember1|null
    */
    public function getPreviewPostRequestBodyRowsNoteMember1(): ?PreviewPostRequestBody_rows_noteMember1 {
        return $this->previewPostRequestBody_rows_noteMember1;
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
            $writer->writeObjectValue(null, $this->getPreviewPostRequestBodyRowsNoteMember1());
        }
    }

    /**
     * Sets the previewPostRequestBody_rows_noteMember1 property value. Composed type representation for type PreviewPostRequestBody_rows_noteMember1
     * @param PreviewPostRequestBody_rows_noteMember1|null $value Value to set for the previewPostRequestBody_rows_noteMember1 property.
    */
    public function setPreviewPostRequestBodyRowsNoteMember1(?PreviewPostRequestBody_rows_noteMember1 $value): void {
        $this->previewPostRequestBody_rows_noteMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
