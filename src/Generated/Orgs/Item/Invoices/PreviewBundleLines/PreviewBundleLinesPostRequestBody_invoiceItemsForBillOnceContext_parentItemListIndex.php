<?php

namespace Tillor\Generated\Orgs\Item\Invoices\PreviewBundleLines;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1
*/
class PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1|null $previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1 Composed type representation for type PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1 $previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex {
        $result = new PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextParentItemListIndexMember1(new PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextParentItemListIndexMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextParentItemListIndexMember1());
        }
        return [];
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        return $this->integer;
    }

    /**
     * Gets the previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1 property value. Composed type representation for type PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1|null
    */
    public function getPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextParentItemListIndexMember1(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1 {
        return $this->previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextParentItemListIndexMember1());
        }
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

    /**
     * Sets the previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1 property value. Composed type representation for type PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1|null $value Value to set for the previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1 property.
    */
    public function setPreviewBundleLinesPostRequestBodyInvoiceItemsForBillOnceContextParentItemListIndexMember1(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1 $value): void {
        $this->previewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndexMember1 = $value;
    }

}
