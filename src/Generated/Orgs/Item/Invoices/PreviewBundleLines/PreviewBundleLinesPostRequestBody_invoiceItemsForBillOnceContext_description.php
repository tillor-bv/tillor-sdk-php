<?php

namespace Tillor\Generated\Orgs\Item\Invoices\PreviewBundleLines;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1, string
*/
class PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1|null $previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1 Composed type representation for type PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1 $previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description {
        $result = new PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextDescriptionMember1(new PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1 property value. Composed type representation for type PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1|null
    */
    public function getPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextDescriptionMember1(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1 {
        return $this->previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1;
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
            $writer->writeObjectValue(null, $this->getPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextDescriptionMember1());
        }
    }

    /**
     * Sets the previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1 property value. Composed type representation for type PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1|null $value Value to set for the previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1 property.
    */
    public function setPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextDescriptionMember1(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1 $value): void {
        $this->previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
