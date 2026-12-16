<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoiceItemWithActionsAndProduct_product_metadataMember1, InvoiceItemWithActionsAndProduct_product_metadataMember2
*/
class InvoiceItemWithActionsAndProduct_product_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InvoiceItemWithActionsAndProduct_product_metadataMember1|null $invoiceItemWithActionsAndProduct_product_metadataMember1 Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember1
    */
    private ?InvoiceItemWithActionsAndProduct_product_metadataMember1 $invoiceItemWithActionsAndProduct_product_metadataMember1 = null;
    
    /**
     * @var InvoiceItemWithActionsAndProduct_product_metadataMember2|null $invoiceItemWithActionsAndProduct_product_metadataMember2 Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember2
    */
    private ?InvoiceItemWithActionsAndProduct_product_metadataMember2 $invoiceItemWithActionsAndProduct_product_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceItemWithActionsAndProduct_product_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceItemWithActionsAndProduct_product_metadata {
        $result = new InvoiceItemWithActionsAndProduct_product_metadata();
        $result->setInvoiceItemWithActionsAndProductProductMetadataMember1(new InvoiceItemWithActionsAndProduct_product_metadataMember1());
        $result->setInvoiceItemWithActionsAndProductProductMetadataMember2(new InvoiceItemWithActionsAndProduct_product_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoiceItemWithActionsAndProductProductMetadataMember1() !== null || $this->getInvoiceItemWithActionsAndProductProductMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoiceItemWithActionsAndProductProductMetadataMember1(), $this->getInvoiceItemWithActionsAndProductProductMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the InvoiceItemWithActionsAndProduct_product_metadataMember1 property value. Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember1
     * @return InvoiceItemWithActionsAndProduct_product_metadataMember1|null
    */
    public function getInvoiceItemWithActionsAndProductProductMetadataMember1(): ?InvoiceItemWithActionsAndProduct_product_metadataMember1 {
        return $this->invoiceItemWithActionsAndProduct_product_metadataMember1;
    }

    /**
     * Gets the InvoiceItemWithActionsAndProduct_product_metadataMember2 property value. Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember2
     * @return InvoiceItemWithActionsAndProduct_product_metadataMember2|null
    */
    public function getInvoiceItemWithActionsAndProductProductMetadataMember2(): ?InvoiceItemWithActionsAndProduct_product_metadataMember2 {
        return $this->invoiceItemWithActionsAndProduct_product_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getInvoiceItemWithActionsAndProductProductMetadataMember1(), $this->getInvoiceItemWithActionsAndProductProductMetadataMember2());
    }

    /**
     * Sets the InvoiceItemWithActionsAndProduct_product_metadataMember1 property value. Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember1
     * @param InvoiceItemWithActionsAndProduct_product_metadataMember1|null $value Value to set for the InvoiceItemWithActionsAndProduct_product_metadataMember1 property.
    */
    public function setInvoiceItemWithActionsAndProductProductMetadataMember1(?InvoiceItemWithActionsAndProduct_product_metadataMember1 $value): void {
        $this->invoiceItemWithActionsAndProduct_product_metadataMember1 = $value;
    }

    /**
     * Sets the InvoiceItemWithActionsAndProduct_product_metadataMember2 property value. Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember2
     * @param InvoiceItemWithActionsAndProduct_product_metadataMember2|null $value Value to set for the InvoiceItemWithActionsAndProduct_product_metadataMember2 property.
    */
    public function setInvoiceItemWithActionsAndProductProductMetadataMember2(?InvoiceItemWithActionsAndProduct_product_metadataMember2 $value): void {
        $this->invoiceItemWithActionsAndProduct_product_metadataMember2 = $value;
    }

}
