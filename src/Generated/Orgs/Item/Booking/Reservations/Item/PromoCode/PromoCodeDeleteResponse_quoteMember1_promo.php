<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodeDeleteResponse_quoteMember1_promoMember1, PromoCodeDeleteResponse_quoteMember1_promoMember2
*/
class PromoCodeDeleteResponse_quoteMember1_promo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_promoMember1|null $promoCodeDeleteResponse_quoteMember1_promoMember1 Composed type representation for type PromoCodeDeleteResponse_quoteMember1_promoMember1
    */
    private ?PromoCodeDeleteResponse_quoteMember1_promoMember1 $promoCodeDeleteResponse_quoteMember1_promoMember1 = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_promoMember2|null $promoCodeDeleteResponse_quoteMember1_promoMember2 Composed type representation for type PromoCodeDeleteResponse_quoteMember1_promoMember2
    */
    private ?PromoCodeDeleteResponse_quoteMember1_promoMember2 $promoCodeDeleteResponse_quoteMember1_promoMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_quoteMember1_promo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_quoteMember1_promo {
        $result = new PromoCodeDeleteResponse_quoteMember1_promo();
        $result->setPromoCodeDeleteResponseQuoteMember1PromoMember1(new PromoCodeDeleteResponse_quoteMember1_promoMember1());
        $result->setPromoCodeDeleteResponseQuoteMember1PromoMember2(new PromoCodeDeleteResponse_quoteMember1_promoMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodeDeleteResponseQuoteMember1PromoMember1() !== null || $this->getPromoCodeDeleteResponseQuoteMember1PromoMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodeDeleteResponseQuoteMember1PromoMember1(), $this->getPromoCodeDeleteResponseQuoteMember1PromoMember2());
        }
        return [];
    }

    /**
     * Gets the promoCodeDeleteResponse_quoteMember1_promoMember1 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1_promoMember1
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember1|null
    */
    public function getPromoCodeDeleteResponseQuoteMember1PromoMember1(): ?PromoCodeDeleteResponse_quoteMember1_promoMember1 {
        return $this->promoCodeDeleteResponse_quoteMember1_promoMember1;
    }

    /**
     * Gets the promoCodeDeleteResponse_quoteMember1_promoMember2 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1_promoMember2
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember2|null
    */
    public function getPromoCodeDeleteResponseQuoteMember1PromoMember2(): ?PromoCodeDeleteResponse_quoteMember1_promoMember2 {
        return $this->promoCodeDeleteResponse_quoteMember1_promoMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPromoCodeDeleteResponseQuoteMember1PromoMember1(), $this->getPromoCodeDeleteResponseQuoteMember1PromoMember2());
    }

    /**
     * Sets the promoCodeDeleteResponse_quoteMember1_promoMember1 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1_promoMember1
     * @param PromoCodeDeleteResponse_quoteMember1_promoMember1|null $value Value to set for the promoCodeDeleteResponse_quoteMember1_promoMember1 property.
    */
    public function setPromoCodeDeleteResponseQuoteMember1PromoMember1(?PromoCodeDeleteResponse_quoteMember1_promoMember1 $value): void {
        $this->promoCodeDeleteResponse_quoteMember1_promoMember1 = $value;
    }

    /**
     * Sets the promoCodeDeleteResponse_quoteMember1_promoMember2 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1_promoMember2
     * @param PromoCodeDeleteResponse_quoteMember1_promoMember2|null $value Value to set for the promoCodeDeleteResponse_quoteMember1_promoMember2 property.
    */
    public function setPromoCodeDeleteResponseQuoteMember1PromoMember2(?PromoCodeDeleteResponse_quoteMember1_promoMember2 $value): void {
        $this->promoCodeDeleteResponse_quoteMember1_promoMember2 = $value;
    }

}
