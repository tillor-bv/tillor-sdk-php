<?php

namespace Tillor\Generated\Orgs\Item\Products;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, ProductsPostRequestBody_ledgerMember1
*/
class ProductsPostRequestBody_ledger implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var ProductsPostRequestBody_ledgerMember1|null $productsPostRequestBody_ledgerMember1 Composed type representation for type ProductsPostRequestBody_ledgerMember1
    */
    private ?ProductsPostRequestBody_ledgerMember1 $productsPostRequestBody_ledgerMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductsPostRequestBody_ledger
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductsPostRequestBody_ledger {
        $result = new ProductsPostRequestBody_ledger();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setProductsPostRequestBodyLedgerMember1(new ProductsPostRequestBody_ledgerMember1());
        }
        return $result;
    }

    /**
     * Gets the double property value. Composed type representation for type float
     * @return float|null
    */
    public function getDouble(): ?float {
        return $this->double;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProductsPostRequestBodyLedgerMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProductsPostRequestBodyLedgerMember1());
        }
        return [];
    }

    /**
     * Gets the productsPostRequestBody_ledgerMember1 property value. Composed type representation for type ProductsPostRequestBody_ledgerMember1
     * @return ProductsPostRequestBody_ledgerMember1|null
    */
    public function getProductsPostRequestBodyLedgerMember1(): ?ProductsPostRequestBody_ledgerMember1 {
        return $this->productsPostRequestBody_ledgerMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getProductsPostRequestBodyLedgerMember1());
        }
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

    /**
     * Sets the productsPostRequestBody_ledgerMember1 property value. Composed type representation for type ProductsPostRequestBody_ledgerMember1
     * @param ProductsPostRequestBody_ledgerMember1|null $value Value to set for the productsPostRequestBody_ledgerMember1 property.
    */
    public function setProductsPostRequestBodyLedgerMember1(?ProductsPostRequestBody_ledgerMember1 $value): void {
        $this->productsPostRequestBody_ledgerMember1 = $value;
    }

}
