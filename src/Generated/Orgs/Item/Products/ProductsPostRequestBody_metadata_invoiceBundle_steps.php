<?php

namespace Tillor\Generated\Orgs\Item\Products;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1, ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2
*/
class ProductsPostRequestBody_metadata_invoiceBundle_steps implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1|null $productsPostRequestBody_metadata_invoiceBundle_stepsMember1 Composed type representation for type ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1
    */
    private ?ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1 $productsPostRequestBody_metadata_invoiceBundle_stepsMember1 = null;
    
    /**
     * @var ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2|null $productsPostRequestBody_metadata_invoiceBundle_stepsMember2 Composed type representation for type ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2
    */
    private ?ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2 $productsPostRequestBody_metadata_invoiceBundle_stepsMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductsPostRequestBody_metadata_invoiceBundle_steps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductsPostRequestBody_metadata_invoiceBundle_steps {
        $result = new ProductsPostRequestBody_metadata_invoiceBundle_steps();
        $result->setProductsPostRequestBodyMetadataInvoiceBundleStepsMember1(new ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1());
        $result->setProductsPostRequestBodyMetadataInvoiceBundleStepsMember2(new ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProductsPostRequestBodyMetadataInvoiceBundleStepsMember1() !== null || $this->getProductsPostRequestBodyMetadataInvoiceBundleStepsMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProductsPostRequestBodyMetadataInvoiceBundleStepsMember1(), $this->getProductsPostRequestBodyMetadataInvoiceBundleStepsMember2());
        }
        return [];
    }

    /**
     * Gets the productsPostRequestBody_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1
     * @return ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1|null
    */
    public function getProductsPostRequestBodyMetadataInvoiceBundleStepsMember1(): ?ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1 {
        return $this->productsPostRequestBody_metadata_invoiceBundle_stepsMember1;
    }

    /**
     * Gets the productsPostRequestBody_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2
     * @return ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2|null
    */
    public function getProductsPostRequestBodyMetadataInvoiceBundleStepsMember2(): ?ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2 {
        return $this->productsPostRequestBody_metadata_invoiceBundle_stepsMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getProductsPostRequestBodyMetadataInvoiceBundleStepsMember1(), $this->getProductsPostRequestBodyMetadataInvoiceBundleStepsMember2());
    }

    /**
     * Sets the productsPostRequestBody_metadata_invoiceBundle_stepsMember1 property value. Composed type representation for type ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1
     * @param ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1|null $value Value to set for the productsPostRequestBody_metadata_invoiceBundle_stepsMember1 property.
    */
    public function setProductsPostRequestBodyMetadataInvoiceBundleStepsMember1(?ProductsPostRequestBody_metadata_invoiceBundle_stepsMember1 $value): void {
        $this->productsPostRequestBody_metadata_invoiceBundle_stepsMember1 = $value;
    }

    /**
     * Sets the productsPostRequestBody_metadata_invoiceBundle_stepsMember2 property value. Composed type representation for type ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2
     * @param ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2|null $value Value to set for the productsPostRequestBody_metadata_invoiceBundle_stepsMember2 property.
    */
    public function setProductsPostRequestBodyMetadataInvoiceBundleStepsMember2(?ProductsPostRequestBody_metadata_invoiceBundle_stepsMember2 $value): void {
        $this->productsPostRequestBody_metadata_invoiceBundle_stepsMember2 = $value;
    }

}
