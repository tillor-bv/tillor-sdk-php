<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Product_metadata_invoiceBundle_stepsMember1, Product_metadata_invoiceBundle_stepsMember2
*/
class Product_metadata_invoiceBundle_steps implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var Product_metadata_invoiceBundle_stepsMember1|null $product_metadata_invoiceBundle_stepsMember1 Composed type representation for type Product_metadata_invoiceBundle_stepsMember1
    */
    private ?Product_metadata_invoiceBundle_stepsMember1 $product_metadata_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var Product_metadata_invoiceBundle_stepsMember2|null $product_metadata_invoiceBundle_stepsMember2 Composed type representation for type Product_metadata_invoiceBundle_stepsMember2
    */
    private ?Product_metadata_invoiceBundle_stepsMember2 $product_metadata_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Product_metadata_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Product_metadata_invoiceBundle_steps {
        $result = new Product_metadata_invoiceBundle_steps();
        $result->setProductMetadataInvoiceBundleStepsMember1(new Product_metadata_invoiceBundle_stepsMember1());
        $result->setProductMetadataInvoiceBundleStepsMember2(new Product_metadata_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProductMetadataInvoiceBundleStepsMember1() !== null || $this->getProductMetadataInvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProductMetadataInvoiceBundleStepsMember1(), $this->getProductMetadataInvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the Product_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type Product_metadata_invoiceBundle_stepsMember1
     * @return Product_metadata_invoiceBundle_stepsMember1|null
    */
    public function getProductMetadataInvoiceBundleStepsMember1(): ?Product_metadata_invoiceBundle_stepsMember1 {
        return $this->product_metadata_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the Product_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type Product_metadata_invoiceBundle_stepsMember2
     * @return Product_metadata_invoiceBundle_stepsMember2|null
    */
    public function getProductMetadataInvoiceBundleStepsMember2(): ?Product_metadata_invoiceBundle_stepsMember2 {
        return $this->product_metadata_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getProductMetadataInvoiceBundleStepsMember1(), $this->getProductMetadataInvoiceBundleStepsMember2());
    }

    /**
     * Sets the Product_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type Product_metadata_invoiceBundle_stepsMember1
     * @param Product_metadata_invoiceBundle_stepsMember1|null $value Value to set for the Product_metadata_invoiceBundle_stepsMember1 property.
    */
    public function setProductMetadataInvoiceBundleStepsMember1(?Product_metadata_invoiceBundle_stepsMember1 $value): void {
        $this->product_metadata_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the Product_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type Product_metadata_invoiceBundle_stepsMember2
     * @param Product_metadata_invoiceBundle_stepsMember2|null $value Value to set for the Product_metadata_invoiceBundle_stepsMember2 property.
    */
    public function setProductMetadataInvoiceBundleStepsMember2(?Product_metadata_invoiceBundle_stepsMember2 $value): void {
        $this->product_metadata_invoiceBundle_stepsMember2 = $value;
    }

}
