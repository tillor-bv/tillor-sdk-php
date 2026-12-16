<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodePostResponse_quoteMember1_promoMember1, PromoCodePostResponse_quoteMember1_promoMember2
*/
class PromoCodePostResponse_quoteMember1_promo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodePostResponse_quoteMember1_promoMember1|null $promoCodePostResponse_quoteMember1_promoMember1 Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember1
    */
    private ?PromoCodePostResponse_quoteMember1_promoMember1 $promoCodePostResponse_quoteMember1_promoMember1 = null;
    
    /**
     * @var PromoCodePostResponse_quoteMember1_promoMember2|null $promoCodePostResponse_quoteMember1_promoMember2 Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember2
    */
    private ?PromoCodePostResponse_quoteMember1_promoMember2 $promoCodePostResponse_quoteMember1_promoMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_quoteMember1_promo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_quoteMember1_promo {
        $result = new PromoCodePostResponse_quoteMember1_promo();
        $result->setPromoCodePostResponseQuoteMember1PromoMember1(new PromoCodePostResponse_quoteMember1_promoMember1());
        $result->setPromoCodePostResponseQuoteMember1PromoMember2(new PromoCodePostResponse_quoteMember1_promoMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponseQuoteMember1PromoMember1() !== null || $this->getPromoCodePostResponseQuoteMember1PromoMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponseQuoteMember1PromoMember1(), $this->getPromoCodePostResponseQuoteMember1PromoMember2());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_quoteMember1_promoMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember1
     * @return PromoCodePostResponse_quoteMember1_promoMember1|null
    */
    public function getPromoCodePostResponseQuoteMember1PromoMember1(): ?PromoCodePostResponse_quoteMember1_promoMember1 {
        return $this->promoCodePostResponse_quoteMember1_promoMember1;
    }

    /**
     * Gets the promoCodePostResponse_quoteMember1_promoMember2 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember2
     * @return PromoCodePostResponse_quoteMember1_promoMember2|null
    */
    public function getPromoCodePostResponseQuoteMember1PromoMember2(): ?PromoCodePostResponse_quoteMember1_promoMember2 {
        return $this->promoCodePostResponse_quoteMember1_promoMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPromoCodePostResponseQuoteMember1PromoMember1(), $this->getPromoCodePostResponseQuoteMember1PromoMember2());
    }

    /**
     * Sets the promoCodePostResponse_quoteMember1_promoMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember1
     * @param PromoCodePostResponse_quoteMember1_promoMember1|null $value Value to set for the promoCodePostResponse_quoteMember1_promoMember1 property.
    */
    public function setPromoCodePostResponseQuoteMember1PromoMember1(?PromoCodePostResponse_quoteMember1_promoMember1 $value): void {
        $this->promoCodePostResponse_quoteMember1_promoMember1 = $value;
    }

    /**
     * Sets the promoCodePostResponse_quoteMember1_promoMember2 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember2
     * @param PromoCodePostResponse_quoteMember1_promoMember2|null $value Value to set for the promoCodePostResponse_quoteMember1_promoMember2 property.
    */
    public function setPromoCodePostResponseQuoteMember1PromoMember2(?PromoCodePostResponse_quoteMember1_promoMember2 $value): void {
        $this->promoCodePostResponse_quoteMember1_promoMember2 = $value;
    }

}
