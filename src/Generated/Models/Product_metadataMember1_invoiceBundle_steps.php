<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Product_metadataMember1_invoiceBundle_stepsMember1, Product_metadataMember1_invoiceBundle_stepsMember2
*/
class Product_metadataMember1_invoiceBundle_steps implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Product_metadataMember1_invoiceBundle_stepsMember1|null $product_metadataMember1_invoiceBundle_stepsMember1 Composed type representation for type Product_metadataMember1_invoiceBundle_stepsMember1
    */
    private ?Product_metadataMember1_invoiceBundle_stepsMember1 $product_metadataMember1_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var Product_metadataMember1_invoiceBundle_stepsMember2|null $product_metadataMember1_invoiceBundle_stepsMember2 Composed type representation for type Product_metadataMember1_invoiceBundle_stepsMember2
    */
    private ?Product_metadataMember1_invoiceBundle_stepsMember2 $product_metadataMember1_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Product_metadataMember1_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Product_metadataMember1_invoiceBundle_steps {
        $result = new Product_metadataMember1_invoiceBundle_steps();
        $result->setProductMetadataMember1InvoiceBundleStepsMember1(new Product_metadataMember1_invoiceBundle_stepsMember1());
        $result->setProductMetadataMember1InvoiceBundleStepsMember2(new Product_metadataMember1_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProductMetadataMember1InvoiceBundleStepsMember1() !== null || $this->getProductMetadataMember1InvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProductMetadataMember1InvoiceBundleStepsMember1(), $this->getProductMetadataMember1InvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the Product_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type Product_metadataMember1_invoiceBundle_stepsMember1
     * @return Product_metadataMember1_invoiceBundle_stepsMember1|null
    */
    public function getProductMetadataMember1InvoiceBundleStepsMember1(): ?Product_metadataMember1_invoiceBundle_stepsMember1 {
        return $this->product_metadataMember1_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the Product_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type Product_metadataMember1_invoiceBundle_stepsMember2
     * @return Product_metadataMember1_invoiceBundle_stepsMember2|null
    */
    public function getProductMetadataMember1InvoiceBundleStepsMember2(): ?Product_metadataMember1_invoiceBundle_stepsMember2 {
        return $this->product_metadataMember1_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getProductMetadataMember1InvoiceBundleStepsMember1(), $this->getProductMetadataMember1InvoiceBundleStepsMember2());
    }

    /**
     * Sets the Product_metadataMember1_invoiceBundle_stepsMember1 property value. Composed type representation for type Product_metadataMember1_invoiceBundle_stepsMember1
     * @param Product_metadataMember1_invoiceBundle_stepsMember1|null $value Value to set for the Product_metadataMember1_invoiceBundle_stepsMember1 property.
    */
    public function setProductMetadataMember1InvoiceBundleStepsMember1(?Product_metadataMember1_invoiceBundle_stepsMember1 $value): void {
        $this->product_metadataMember1_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the Product_metadataMember1_invoiceBundle_stepsMember2 property value. Composed type representation for type Product_metadataMember1_invoiceBundle_stepsMember2
     * @param Product_metadataMember1_invoiceBundle_stepsMember2|null $value Value to set for the Product_metadataMember1_invoiceBundle_stepsMember2 property.
    */
    public function setProductMetadataMember1InvoiceBundleStepsMember2(?Product_metadataMember1_invoiceBundle_stepsMember2 $value): void {
        $this->product_metadataMember1_invoiceBundle_stepsMember2 = $value;
    }

}
