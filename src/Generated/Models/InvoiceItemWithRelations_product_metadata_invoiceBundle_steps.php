<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1, InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2
*/
class InvoiceItemWithRelations_product_metadata_invoiceBundle_steps implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1|null $invoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1 Composed type representation for type InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1
    */
    private ?InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1 $invoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2|null $invoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2 Composed type representation for type InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2
    */
    private ?InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2 $invoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceItemWithRelations_product_metadata_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceItemWithRelations_product_metadata_invoiceBundle_steps {
        $result = new InvoiceItemWithRelations_product_metadata_invoiceBundle_steps();
        $result->setInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember1(new InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1());
        $result->setInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember2(new InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember1() !== null || $this->getInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember1(), $this->getInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1
     * @return InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1|null
    */
    public function getInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember1(): ?InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1 {
        return $this->invoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2
     * @return InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2|null
    */
    public function getInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember2(): ?InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2 {
        return $this->invoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember1(), $this->getInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember2());
    }

    /**
     * Sets the InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1
     * @param InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1|null $value Value to set for the InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1 property.
    */
    public function setInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember1(?InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1 $value): void {
        $this->invoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2
     * @param InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2|null $value Value to set for the InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2 property.
    */
    public function setInvoiceItemWithRelationsProductMetadataInvoiceBundleStepsMember2(?InvoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2 $value): void {
        $this->invoiceItemWithRelations_product_metadata_invoiceBundle_stepsMember2 = $value;
    }

}
