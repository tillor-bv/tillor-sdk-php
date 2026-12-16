<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CatalogGetResponse_promoCodes_maxUsesMember1, int
*/
class CatalogGetResponse_promoCodes_maxUses implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CatalogGetResponse_promoCodes_maxUsesMember1|null $catalogGetResponse_promoCodes_maxUsesMember1 Composed type representation for type CatalogGetResponse_promoCodes_maxUsesMember1
    */
    private ?CatalogGetResponse_promoCodes_maxUsesMember1 $catalogGetResponse_promoCodes_maxUsesMember1 = null;
    
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_promoCodes_maxUses
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_promoCodes_maxUses {
        $result = new CatalogGetResponse_promoCodes_maxUses();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setCatalogGetResponsePromoCodesMaxUsesMember1(new CatalogGetResponse_promoCodes_maxUsesMember1());
        }
        return $result;
    }

    /**
     * Gets the catalogGetResponse_promoCodes_maxUsesMember1 property value. Composed type representation for type CatalogGetResponse_promoCodes_maxUsesMember1
     * @return CatalogGetResponse_promoCodes_maxUsesMember1|null
    */
    public function getCatalogGetResponsePromoCodesMaxUsesMember1(): ?CatalogGetResponse_promoCodes_maxUsesMember1 {
        return $this->catalogGetResponse_promoCodes_maxUsesMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCatalogGetResponsePromoCodesMaxUsesMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCatalogGetResponsePromoCodesMaxUsesMember1());
        }
        return [];
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        return $this->integer;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getCatalogGetResponsePromoCodesMaxUsesMember1());
        }
    }

    /**
     * Sets the catalogGetResponse_promoCodes_maxUsesMember1 property value. Composed type representation for type CatalogGetResponse_promoCodes_maxUsesMember1
     * @param CatalogGetResponse_promoCodes_maxUsesMember1|null $value Value to set for the catalogGetResponse_promoCodes_maxUsesMember1 property.
    */
    public function setCatalogGetResponsePromoCodesMaxUsesMember1(?CatalogGetResponse_promoCodes_maxUsesMember1 $value): void {
        $this->catalogGetResponse_promoCodes_maxUsesMember1 = $value;
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

}
