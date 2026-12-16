<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1, InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2
*/
class InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_steps implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1|null $invoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1 Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1
    */
    private ?InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1 $invoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2|null $invoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2 Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2
    */
    private ?InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2 $invoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_steps {
        $result = new InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_steps();
        $result->setInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember1(new InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1());
        $result->setInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember2(new InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember1() !== null || $this->getInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember1(), $this->getInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1
     * @return InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1|null
    */
    public function getInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember1(): ?InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1 {
        return $this->invoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2
     * @return InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2|null
    */
    public function getInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember2(): ?InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2 {
        return $this->invoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember1(), $this->getInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember2());
    }

    /**
     * Sets the InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1
     * @param InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1|null $value Value to set for the InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1 property.
    */
    public function setInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember1(?InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1 $value): void {
        $this->invoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2
     * @param InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2|null $value Value to set for the InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2 property.
    */
    public function setInvoiceItemWithActionsAndProductProductMetadataMember1InvoiceBundleStepsMember2(?InvoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2 $value): void {
        $this->invoiceItemWithActionsAndProduct_product_metadataMember1_invoiceBundle_stepsMember2 = $value;
    }

}
