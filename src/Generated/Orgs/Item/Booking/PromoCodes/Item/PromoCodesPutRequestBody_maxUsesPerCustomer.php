<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, PromoCodesPutRequestBody_maxUsesPerCustomerMember1
*/
class PromoCodesPutRequestBody_maxUsesPerCustomer implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var PromoCodesPutRequestBody_maxUsesPerCustomerMember1|null $promoCodesPutRequestBody_maxUsesPerCustomerMember1 Composed type representation for type PromoCodesPutRequestBody_maxUsesPerCustomerMember1
    */
    private ?PromoCodesPutRequestBody_maxUsesPerCustomerMember1 $promoCodesPutRequestBody_maxUsesPerCustomerMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPutRequestBody_maxUsesPerCustomer
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPutRequestBody_maxUsesPerCustomer {
        $result = new PromoCodesPutRequestBody_maxUsesPerCustomer();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setPromoCodesPutRequestBodyMaxUsesPerCustomerMember1(new PromoCodesPutRequestBody_maxUsesPerCustomerMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPutRequestBodyMaxUsesPerCustomerMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPutRequestBodyMaxUsesPerCustomerMember1());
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
     * Gets the PromoCodesPutRequestBody_maxUsesPerCustomerMember1 property value. Composed type representation for type PromoCodesPutRequestBody_maxUsesPerCustomerMember1
     * @return PromoCodesPutRequestBody_maxUsesPerCustomerMember1|null
    */
    public function getPromoCodesPutRequestBodyMaxUsesPerCustomerMember1(): ?PromoCodesPutRequestBody_maxUsesPerCustomerMember1 {
        return $this->promoCodesPutRequestBody_maxUsesPerCustomerMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodesPutRequestBodyMaxUsesPerCustomerMember1());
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
     * Sets the PromoCodesPutRequestBody_maxUsesPerCustomerMember1 property value. Composed type representation for type PromoCodesPutRequestBody_maxUsesPerCustomerMember1
     * @param PromoCodesPutRequestBody_maxUsesPerCustomerMember1|null $value Value to set for the PromoCodesPutRequestBody_maxUsesPerCustomerMember1 property.
    */
    public function setPromoCodesPutRequestBodyMaxUsesPerCustomerMember1(?PromoCodesPutRequestBody_maxUsesPerCustomerMember1 $value): void {
        $this->promoCodesPutRequestBody_maxUsesPerCustomerMember1 = $value;
    }

}
