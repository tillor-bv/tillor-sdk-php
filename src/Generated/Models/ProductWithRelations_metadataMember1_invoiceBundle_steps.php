<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1, ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2
*/
class ProductWithRelations_metadataMember1_invoiceBundle_steps implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1|null $productWithRelations_metadataMember1_invoiceBundle_stepsMember1 Composed type representation for type ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1
    */
    private ?ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1 $productWithRelations_metadataMember1_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2|null $productWithRelations_metadataMember1_invoiceBundle_stepsMember2 Composed type representation for type ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2
    */
    private ?ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2 $productWithRelations_metadataMember1_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductWithRelations_metadataMember1_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductWithRelations_metadataMember1_invoiceBundle_steps {
        $result = new ProductWithRelations_metadataMember1_invoiceBundle_steps();
        $result->setProductWithRelationsMetadataMember1InvoiceBundleStepsMember1(new ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1());
        $result->setProductWithRelationsMetadataMember1InvoiceBundleStepsMember2(new ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProductWithRelationsMetadataMember1InvoiceBundleStepsMember1() !== null || $this->getProductWithRelationsMetadataMember1InvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProductWithRelationsMetadataMember1InvoiceBundleStepsMember1(), $this->getProductWithRelationsMetadataMember1InvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1
     * @return ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1|null
    */
    public function getProductWithRelationsMetadataMember1InvoiceBundleStepsMember1(): ?ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1 {
        return $this->productWithRelations_metadataMember1_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2
     * @return ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2|null
    */
    public function getProductWithRelationsMetadataMember1InvoiceBundleStepsMember2(): ?ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2 {
        return $this->productWithRelations_metadataMember1_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getProductWithRelationsMetadataMember1InvoiceBundleStepsMember1(), $this->getProductWithRelationsMetadataMember1InvoiceBundleStepsMember2());
    }

    /**
     * Sets the ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1
     * @param ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1|null $value Value to set for the ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1 property.
    */
    public function setProductWithRelationsMetadataMember1InvoiceBundleStepsMember1(?ProductWithRelations_metadataMember1_invoiceBundle_stepsMember1 $value): void {
        $this->productWithRelations_metadataMember1_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2
     * @param ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2|null $value Value to set for the ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2 property.
    */
    public function setProductWithRelationsMetadataMember1InvoiceBundleStepsMember2(?ProductWithRelations_metadataMember1_invoiceBundle_stepsMember2 $value): void {
        $this->productWithRelations_metadataMember1_invoiceBundle_stepsMember2 = $value;
    }

}
