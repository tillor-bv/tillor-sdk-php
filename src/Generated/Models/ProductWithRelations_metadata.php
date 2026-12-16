<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ProductWithRelations_metadataMember1, ProductWithRelations_metadataMember2
*/
class ProductWithRelations_metadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ProductWithRelations_metadataMember1|null $productWithRelations_metadataMember1 Composed type representation for type ProductWithRelations_metadataMember1
    */
    private ?ProductWithRelations_metadataMember1 $productWithRelations_metadataMember1 = null;
    
    /**
     * @var ProductWithRelations_metadataMember2|null $productWithRelations_metadataMember2 Composed type representation for type ProductWithRelations_metadataMember2
    */
    private ?ProductWithRelations_metadataMember2 $productWithRelations_metadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductWithRelations_metadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductWithRelations_metadata {
        $result = new ProductWithRelations_metadata();
        $result->setProductWithRelationsMetadataMember1(new ProductWithRelations_metadataMember1());
        $result->setProductWithRelationsMetadataMember2(new ProductWithRelations_metadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getProductWithRelationsMetadataMember1() !== null || $this->getProductWithRelationsMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getProductWithRelationsMetadataMember1(), $this->getProductWithRelationsMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the ProductWithRelations_metadataMember1 property value. Composed type representation for type ProductWithRelations_metadataMember1
     * @return ProductWithRelations_metadataMember1|null
    */
    public function getProductWithRelationsMetadataMember1(): ?ProductWithRelations_metadataMember1 {
        return $this->productWithRelations_metadataMember1;
    }

    /**
     * Gets the ProductWithRelations_metadataMember2 property value. Composed type representation for type ProductWithRelations_metadataMember2
     * @return ProductWithRelations_metadataMember2|null
    */
    public function getProductWithRelationsMetadataMember2(): ?ProductWithRelations_metadataMember2 {
        return $this->productWithRelations_metadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getProductWithRelationsMetadataMember1(), $this->getProductWithRelationsMetadataMember2());
    }

    /**
     * Sets the ProductWithRelations_metadataMember1 property value. Composed type representation for type ProductWithRelations_metadataMember1
     * @param ProductWithRelations_metadataMember1|null $value Value to set for the ProductWithRelations_metadataMember1 property.
    */
    public function setProductWithRelationsMetadataMember1(?ProductWithRelations_metadataMember1 $value): void {
        $this->productWithRelations_metadataMember1 = $value;
    }

    /**
     * Sets the ProductWithRelations_metadataMember2 property value. Composed type representation for type ProductWithRelations_metadataMember2
     * @param ProductWithRelations_metadataMember2|null $value Value to set for the ProductWithRelations_metadataMember2 property.
    */
    public function setProductWithRelationsMetadataMember2(?ProductWithRelations_metadataMember2 $value): void {
        $this->productWithRelations_metadataMember2 = $value;
    }

}
