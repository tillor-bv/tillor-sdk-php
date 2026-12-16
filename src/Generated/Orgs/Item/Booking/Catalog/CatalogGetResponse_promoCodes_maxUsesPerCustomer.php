<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1, int
*/
class CatalogGetResponse_promoCodes_maxUsesPerCustomer implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1|null $catalogGetResponse_promoCodes_maxUsesPerCustomerMember1 Composed type representation for type CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1
    */
    private ?CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1 $catalogGetResponse_promoCodes_maxUsesPerCustomerMember1 = null;
    
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_promoCodes_maxUsesPerCustomer
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_promoCodes_maxUsesPerCustomer {
        $result = new CatalogGetResponse_promoCodes_maxUsesPerCustomer();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setCatalogGetResponsePromoCodesMaxUsesPerCustomerMember1(new CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1());
        }
        return $result;
    }

    /**
     * Gets the catalogGetResponse_promoCodes_maxUsesPerCustomerMember1 property value. Composed type representation for type CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1
     * @return CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1|null
    */
    public function getCatalogGetResponsePromoCodesMaxUsesPerCustomerMember1(): ?CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1 {
        return $this->catalogGetResponse_promoCodes_maxUsesPerCustomerMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCatalogGetResponsePromoCodesMaxUsesPerCustomerMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCatalogGetResponsePromoCodesMaxUsesPerCustomerMember1());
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
            $writer->writeObjectValue(null, $this->getCatalogGetResponsePromoCodesMaxUsesPerCustomerMember1());
        }
    }

    /**
     * Sets the catalogGetResponse_promoCodes_maxUsesPerCustomerMember1 property value. Composed type representation for type CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1
     * @param CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1|null $value Value to set for the catalogGetResponse_promoCodes_maxUsesPerCustomerMember1 property.
    */
    public function setCatalogGetResponsePromoCodesMaxUsesPerCustomerMember1(?CatalogGetResponse_promoCodes_maxUsesPerCustomerMember1 $value): void {
        $this->catalogGetResponse_promoCodes_maxUsesPerCustomerMember1 = $value;
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

}
