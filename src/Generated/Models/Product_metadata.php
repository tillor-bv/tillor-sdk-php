<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Product_metadataMember1, Product_metadataMember2
*/
class Product_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Product_metadataMember1|null $product_metadataMember1 Composed type representation for type Product_metadataMember1
    */
    private ?Product_metadataMember1 $product_metadataMember1 = null;
    
    /**
     * @var Product_metadataMember2|null $product_metadataMember2 Composed type representation for type Product_metadataMember2
    */
    private ?Product_metadataMember2 $product_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Product_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Product_metadata {
        $result = new Product_metadata();
        $result->setProductMetadataMember1(new Product_metadataMember1());
        $result->setProductMetadataMember2(new Product_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProductMetadataMember1() !== null || $this->getProductMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProductMetadataMember1(), $this->getProductMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the Product_metadataMember1 property value. Composed type representation for type Product_metadataMember1
     * @return Product_metadataMember1|null
    */
    public function getProductMetadataMember1(): ?Product_metadataMember1 {
        return $this->product_metadataMember1;
    }

    /**
     * Gets the Product_metadataMember2 property value. Composed type representation for type Product_metadataMember2
     * @return Product_metadataMember2|null
    */
    public function getProductMetadataMember2(): ?Product_metadataMember2 {
        return $this->product_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getProductMetadataMember1(), $this->getProductMetadataMember2());
    }

    /**
     * Sets the Product_metadataMember1 property value. Composed type representation for type Product_metadataMember1
     * @param Product_metadataMember1|null $value Value to set for the Product_metadataMember1 property.
    */
    public function setProductMetadataMember1(?Product_metadataMember1 $value): void {
        $this->product_metadataMember1 = $value;
    }

    /**
     * Sets the Product_metadataMember2 property value. Composed type representation for type Product_metadataMember2
     * @param Product_metadataMember2|null $value Value to set for the Product_metadataMember2 property.
    */
    public function setProductMetadataMember2(?Product_metadataMember2 $value): void {
        $this->product_metadataMember2 = $value;
    }

}
