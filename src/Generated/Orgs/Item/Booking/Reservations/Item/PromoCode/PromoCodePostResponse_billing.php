<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodePostResponse_billingMember1, PromoCodePostResponse_billingMember2
*/
class PromoCodePostResponse_billing implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodePostResponse_billingMember1|null $promoCodePostResponse_billingMember1 Composed type representation for type PromoCodePostResponse_billingMember1
    */
    private ?PromoCodePostResponse_billingMember1 $promoCodePostResponse_billingMember1 = null;
    
    /**
     * @var PromoCodePostResponse_billingMember2|null $promoCodePostResponse_billingMember2 Composed type representation for type PromoCodePostResponse_billingMember2
    */
    private ?PromoCodePostResponse_billingMember2 $promoCodePostResponse_billingMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_billing
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_billing {
        $result = new PromoCodePostResponse_billing();
        $result->setPromoCodePostResponseBillingMember1(new PromoCodePostResponse_billingMember1());
        $result->setPromoCodePostResponseBillingMember2(new PromoCodePostResponse_billingMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponseBillingMember1() !== null || $this->getPromoCodePostResponseBillingMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponseBillingMember1(), $this->getPromoCodePostResponseBillingMember2());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_billingMember1 property value. Composed type representation for type PromoCodePostResponse_billingMember1
     * @return PromoCodePostResponse_billingMember1|null
    */
    public function getPromoCodePostResponseBillingMember1(): ?PromoCodePostResponse_billingMember1 {
        return $this->promoCodePostResponse_billingMember1;
    }

    /**
     * Gets the promoCodePostResponse_billingMember2 property value. Composed type representation for type PromoCodePostResponse_billingMember2
     * @return PromoCodePostResponse_billingMember2|null
    */
    public function getPromoCodePostResponseBillingMember2(): ?PromoCodePostResponse_billingMember2 {
        return $this->promoCodePostResponse_billingMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPromoCodePostResponseBillingMember1(), $this->getPromoCodePostResponseBillingMember2());
    }

    /**
     * Sets the promoCodePostResponse_billingMember1 property value. Composed type representation for type PromoCodePostResponse_billingMember1
     * @param PromoCodePostResponse_billingMember1|null $value Value to set for the promoCodePostResponse_billingMember1 property.
    */
    public function setPromoCodePostResponseBillingMember1(?PromoCodePostResponse_billingMember1 $value): void {
        $this->promoCodePostResponse_billingMember1 = $value;
    }

    /**
     * Sets the promoCodePostResponse_billingMember2 property value. Composed type representation for type PromoCodePostResponse_billingMember2
     * @param PromoCodePostResponse_billingMember2|null $value Value to set for the promoCodePostResponse_billingMember2 property.
    */
    public function setPromoCodePostResponseBillingMember2(?PromoCodePostResponse_billingMember2 $value): void {
        $this->promoCodePostResponse_billingMember2 = $value;
    }

}
