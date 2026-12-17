<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ProductWithRelations_metadata_invoiceBundle_stepsMember1, ProductWithRelations_metadata_invoiceBundle_stepsMember2
*/
class ProductWithRelations_metadata_invoiceBundle_steps implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var ProductWithRelations_metadata_invoiceBundle_stepsMember1|null $productWithRelations_metadata_invoiceBundle_stepsMember1 Composed type representation for type ProductWithRelations_metadata_invoiceBundle_stepsMember1
    */
    private ?ProductWithRelations_metadata_invoiceBundle_stepsMember1 $productWithRelations_metadata_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var ProductWithRelations_metadata_invoiceBundle_stepsMember2|null $productWithRelations_metadata_invoiceBundle_stepsMember2 Composed type representation for type ProductWithRelations_metadata_invoiceBundle_stepsMember2
    */
    private ?ProductWithRelations_metadata_invoiceBundle_stepsMember2 $productWithRelations_metadata_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductWithRelations_metadata_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductWithRelations_metadata_invoiceBundle_steps {
        $result = new ProductWithRelations_metadata_invoiceBundle_steps();
        $result->setProductWithRelationsMetadataInvoiceBundleStepsMember1(new ProductWithRelations_metadata_invoiceBundle_stepsMember1());
        $result->setProductWithRelationsMetadataInvoiceBundleStepsMember2(new ProductWithRelations_metadata_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProductWithRelationsMetadataInvoiceBundleStepsMember1() !== null || $this->getProductWithRelationsMetadataInvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProductWithRelationsMetadataInvoiceBundleStepsMember1(), $this->getProductWithRelationsMetadataInvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the ProductWithRelations_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type ProductWithRelations_metadata_invoiceBundle_stepsMember1
     * @return ProductWithRelations_metadata_invoiceBundle_stepsMember1|null
    */
    public function getProductWithRelationsMetadataInvoiceBundleStepsMember1(): ?ProductWithRelations_metadata_invoiceBundle_stepsMember1 {
        return $this->productWithRelations_metadata_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the ProductWithRelations_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type ProductWithRelations_metadata_invoiceBundle_stepsMember2
     * @return ProductWithRelations_metadata_invoiceBundle_stepsMember2|null
    */
    public function getProductWithRelationsMetadataInvoiceBundleStepsMember2(): ?ProductWithRelations_metadata_invoiceBundle_stepsMember2 {
        return $this->productWithRelations_metadata_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getProductWithRelationsMetadataInvoiceBundleStepsMember1(), $this->getProductWithRelationsMetadataInvoiceBundleStepsMember2());
    }

    /**
     * Sets the ProductWithRelations_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type ProductWithRelations_metadata_invoiceBundle_stepsMember1
     * @param ProductWithRelations_metadata_invoiceBundle_stepsMember1|null $value Value to set for the ProductWithRelations_metadata_invoiceBundle_stepsMember1 property.
    */
    public function setProductWithRelationsMetadataInvoiceBundleStepsMember1(?ProductWithRelations_metadata_invoiceBundle_stepsMember1 $value): void {
        $this->productWithRelations_metadata_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the ProductWithRelations_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type ProductWithRelations_metadata_invoiceBundle_stepsMember2
     * @param ProductWithRelations_metadata_invoiceBundle_stepsMember2|null $value Value to set for the ProductWithRelations_metadata_invoiceBundle_stepsMember2 property.
    */
    public function setProductWithRelationsMetadataInvoiceBundleStepsMember2(?ProductWithRelations_metadata_invoiceBundle_stepsMember2 $value): void {
        $this->productWithRelations_metadata_invoiceBundle_stepsMember2 = $value;
    }

}
