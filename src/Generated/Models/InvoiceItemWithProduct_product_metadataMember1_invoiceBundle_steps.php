<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1, InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2
*/
class InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_steps implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1|null $invoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1 Composed type representation for type InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1
    */
    private ?InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1 $invoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2|null $invoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2 Composed type representation for type InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2
    */
    private ?InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2 $invoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_steps {
        $result = new InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_steps();
        $result->setInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember1(new InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1());
        $result->setInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember2(new InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember1() !== null || $this->getInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember1(), $this->getInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1
     * @return InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1|null
    */
    public function getInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember1(): ?InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1 {
        return $this->invoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2
     * @return InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2|null
    */
    public function getInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember2(): ?InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2 {
        return $this->invoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember1(), $this->getInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember2());
    }

    /**
     * Sets the InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1
     * @param InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1|null $value Value to set for the InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1 property.
    */
    public function setInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember1(?InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1 $value): void {
        $this->invoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2
     * @param InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2|null $value Value to set for the InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2 property.
    */
    public function setInvoiceItemWithProductProductMetadataMember1InvoiceBundleStepsMember2(?InvoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2 $value): void {
        $this->invoiceItemWithProduct_product_metadataMember1_invoiceBundle_stepsMember2 = $value;
    }

}
