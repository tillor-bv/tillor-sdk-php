<?php

namespace Tillor\Generated\Orgs\Item\Products;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ProductsPostRequestBody_descriptionMember1, string
*/
class ProductsPostRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ProductsPostRequestBody_descriptionMember1|null $productsPostRequestBody_descriptionMember1 Composed type representation for type ProductsPostRequestBody_descriptionMember1
    */
    private ?ProductsPostRequestBody_descriptionMember1 $productsPostRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductsPostRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductsPostRequestBody_description {
        $result = new ProductsPostRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setProductsPostRequestBodyDescriptionMember1(new ProductsPostRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProductsPostRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProductsPostRequestBodyDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the productsPostRequestBody_descriptionMember1 property value. Composed type representation for type ProductsPostRequestBody_descriptionMember1
     * @return ProductsPostRequestBody_descriptionMember1|null
    */
    public function getProductsPostRequestBodyDescriptionMember1(): ?ProductsPostRequestBody_descriptionMember1 {
        return $this->productsPostRequestBody_descriptionMember1;
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getProductsPostRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the productsPostRequestBody_descriptionMember1 property value. Composed type representation for type ProductsPostRequestBody_descriptionMember1
     * @param ProductsPostRequestBody_descriptionMember1|null $value Value to set for the productsPostRequestBody_descriptionMember1 property.
    */
    public function setProductsPostRequestBodyDescriptionMember1(?ProductsPostRequestBody_descriptionMember1 $value): void {
        $this->productsPostRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
