<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, PromoCodesPostRequestBody_maxUsesPerCustomerMember1
*/
class PromoCodesPostRequestBody_maxUsesPerCustomer implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var PromoCodesPostRequestBody_maxUsesPerCustomerMember1|null $promoCodesPostRequestBody_maxUsesPerCustomerMember1 Composed type representation for type PromoCodesPostRequestBody_maxUsesPerCustomerMember1
    */
    private ?PromoCodesPostRequestBody_maxUsesPerCustomerMember1 $promoCodesPostRequestBody_maxUsesPerCustomerMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_maxUsesPerCustomer
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_maxUsesPerCustomer {
        $result = new PromoCodesPostRequestBody_maxUsesPerCustomer();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setPromoCodesPostRequestBodyMaxUsesPerCustomerMember1(new PromoCodesPostRequestBody_maxUsesPerCustomerMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPostRequestBodyMaxUsesPerCustomerMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyMaxUsesPerCustomerMember1());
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
     * Gets the promoCodesPostRequestBody_maxUsesPerCustomerMember1 property value. Composed type representation for type PromoCodesPostRequestBody_maxUsesPerCustomerMember1
     * @return PromoCodesPostRequestBody_maxUsesPerCustomerMember1|null
    */
    public function getPromoCodesPostRequestBodyMaxUsesPerCustomerMember1(): ?PromoCodesPostRequestBody_maxUsesPerCustomerMember1 {
        return $this->promoCodesPostRequestBody_maxUsesPerCustomerMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyMaxUsesPerCustomerMember1());
        }
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

    /**
     * Sets the promoCodesPostRequestBody_maxUsesPerCustomerMember1 property value. Composed type representation for type PromoCodesPostRequestBody_maxUsesPerCustomerMember1
     * @param PromoCodesPostRequestBody_maxUsesPerCustomerMember1|null $value Value to set for the promoCodesPostRequestBody_maxUsesPerCustomerMember1 property.
    */
    public function setPromoCodesPostRequestBodyMaxUsesPerCustomerMember1(?PromoCodesPostRequestBody_maxUsesPerCustomerMember1 $value): void {
        $this->promoCodesPostRequestBody_maxUsesPerCustomerMember1 = $value;
    }

}
