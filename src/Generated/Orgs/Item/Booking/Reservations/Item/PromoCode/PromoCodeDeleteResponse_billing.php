<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodeDeleteResponse_billingMember1, PromoCodeDeleteResponse_billingMember2
*/
class PromoCodeDeleteResponse_billing implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodeDeleteResponse_billingMember1|null $promoCodeDeleteResponse_billingMember1 Composed type representation for type PromoCodeDeleteResponse_billingMember1
    */
    private ?PromoCodeDeleteResponse_billingMember1 $promoCodeDeleteResponse_billingMember1 = null;
    
    /**
     * @var PromoCodeDeleteResponse_billingMember2|null $promoCodeDeleteResponse_billingMember2 Composed type representation for type PromoCodeDeleteResponse_billingMember2
    */
    private ?PromoCodeDeleteResponse_billingMember2 $promoCodeDeleteResponse_billingMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_billing
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_billing {
        $result = new PromoCodeDeleteResponse_billing();
        $result->setPromoCodeDeleteResponseBillingMember1(new PromoCodeDeleteResponse_billingMember1());
        $result->setPromoCodeDeleteResponseBillingMember2(new PromoCodeDeleteResponse_billingMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodeDeleteResponseBillingMember1() !== null || $this->getPromoCodeDeleteResponseBillingMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodeDeleteResponseBillingMember1(), $this->getPromoCodeDeleteResponseBillingMember2());
        }
        return [];
    }

    /**
     * Gets the promoCodeDeleteResponse_billingMember1 property value. Composed type representation for type PromoCodeDeleteResponse_billingMember1
     * @return PromoCodeDeleteResponse_billingMember1|null
    */
    public function getPromoCodeDeleteResponseBillingMember1(): ?PromoCodeDeleteResponse_billingMember1 {
        return $this->promoCodeDeleteResponse_billingMember1;
    }

    /**
     * Gets the promoCodeDeleteResponse_billingMember2 property value. Composed type representation for type PromoCodeDeleteResponse_billingMember2
     * @return PromoCodeDeleteResponse_billingMember2|null
    */
    public function getPromoCodeDeleteResponseBillingMember2(): ?PromoCodeDeleteResponse_billingMember2 {
        return $this->promoCodeDeleteResponse_billingMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPromoCodeDeleteResponseBillingMember1(), $this->getPromoCodeDeleteResponseBillingMember2());
    }

    /**
     * Sets the promoCodeDeleteResponse_billingMember1 property value. Composed type representation for type PromoCodeDeleteResponse_billingMember1
     * @param PromoCodeDeleteResponse_billingMember1|null $value Value to set for the promoCodeDeleteResponse_billingMember1 property.
    */
    public function setPromoCodeDeleteResponseBillingMember1(?PromoCodeDeleteResponse_billingMember1 $value): void {
        $this->promoCodeDeleteResponse_billingMember1 = $value;
    }

    /**
     * Sets the promoCodeDeleteResponse_billingMember2 property value. Composed type representation for type PromoCodeDeleteResponse_billingMember2
     * @param PromoCodeDeleteResponse_billingMember2|null $value Value to set for the promoCodeDeleteResponse_billingMember2 property.
    */
    public function setPromoCodeDeleteResponseBillingMember2(?PromoCodeDeleteResponse_billingMember2 $value): void {
        $this->promoCodeDeleteResponse_billingMember2 = $value;
    }

}
