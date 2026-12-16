<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes InvoiceItemWithRelations_product_metadataMember1, InvoiceItemWithRelations_product_metadataMember2
*/
class InvoiceItemWithRelations_product_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var InvoiceItemWithRelations_product_metadataMember1|null $invoiceItemWithRelations_product_metadataMember1 Composed type representation for type InvoiceItemWithRelations_product_metadataMember1
    */
    private ?InvoiceItemWithRelations_product_metadataMember1 $invoiceItemWithRelations_product_metadataMember1 = null;
    
    /**
     * @var InvoiceItemWithRelations_product_metadataMember2|null $invoiceItemWithRelations_product_metadataMember2 Composed type representation for type InvoiceItemWithRelations_product_metadataMember2
    */
    private ?InvoiceItemWithRelations_product_metadataMember2 $invoiceItemWithRelations_product_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceItemWithRelations_product_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceItemWithRelations_product_metadata {
        $result = new InvoiceItemWithRelations_product_metadata();
        $result->setInvoiceItemWithRelationsProductMetadataMember1(new InvoiceItemWithRelations_product_metadataMember1());
        $result->setInvoiceItemWithRelationsProductMetadataMember2(new InvoiceItemWithRelations_product_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getInvoiceItemWithRelationsProductMetadataMember1() !== null || $this->getInvoiceItemWithRelationsProductMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getInvoiceItemWithRelationsProductMetadataMember1(), $this->getInvoiceItemWithRelationsProductMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the InvoiceItemWithRelations_product_metadataMember1 property value. Composed type representation for type InvoiceItemWithRelations_product_metadataMember1
     * @return InvoiceItemWithRelations_product_metadataMember1|null
    */
    public function getInvoiceItemWithRelationsProductMetadataMember1(): ?InvoiceItemWithRelations_product_metadataMember1 {
        return $this->invoiceItemWithRelations_product_metadataMember1;
    }

    /**
     * Gets the InvoiceItemWithRelations_product_metadataMember2 property value. Composed type representation for type InvoiceItemWithRelations_product_metadataMember2
     * @return InvoiceItemWithRelations_product_metadataMember2|null
    */
    public function getInvoiceItemWithRelationsProductMetadataMember2(): ?InvoiceItemWithRelations_product_metadataMember2 {
        return $this->invoiceItemWithRelations_product_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getInvoiceItemWithRelationsProductMetadataMember1(), $this->getInvoiceItemWithRelationsProductMetadataMember2());
    }

    /**
     * Sets the InvoiceItemWithRelations_product_metadataMember1 property value. Composed type representation for type InvoiceItemWithRelations_product_metadataMember1
     * @param InvoiceItemWithRelations_product_metadataMember1|null $value Value to set for the InvoiceItemWithRelations_product_metadataMember1 property.
    */
    public function setInvoiceItemWithRelationsProductMetadataMember1(?InvoiceItemWithRelations_product_metadataMember1 $value): void {
        $this->invoiceItemWithRelations_product_metadataMember1 = $value;
    }

    /**
     * Sets the InvoiceItemWithRelations_product_metadataMember2 property value. Composed type representation for type InvoiceItemWithRelations_product_metadataMember2
     * @param InvoiceItemWithRelations_product_metadataMember2|null $value Value to set for the InvoiceItemWithRelations_product_metadataMember2 property.
    */
    public function setInvoiceItemWithRelationsProductMetadataMember2(?InvoiceItemWithRelations_product_metadataMember2 $value): void {
        $this->invoiceItemWithRelations_product_metadataMember2 = $value;
    }

}
