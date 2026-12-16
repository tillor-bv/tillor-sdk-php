<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodeDeleteResponse_quoteMember1, PromoCodeDeleteResponse_quoteMember2
*/
class PromoCodeDeleteResponse_quote implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodeDeleteResponse_quoteMember1|null $promoCodeDeleteResponse_quoteMember1 Composed type representation for type PromoCodeDeleteResponse_quoteMember1
    */
    private ?PromoCodeDeleteResponse_quoteMember1 $promoCodeDeleteResponse_quoteMember1 = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember2|null $promoCodeDeleteResponse_quoteMember2 Composed type representation for type PromoCodeDeleteResponse_quoteMember2
    */
    private ?PromoCodeDeleteResponse_quoteMember2 $promoCodeDeleteResponse_quoteMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_quote
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_quote {
        $result = new PromoCodeDeleteResponse_quote();
        $result->setPromoCodeDeleteResponseQuoteMember1(new PromoCodeDeleteResponse_quoteMember1());
        $result->setPromoCodeDeleteResponseQuoteMember2(new PromoCodeDeleteResponse_quoteMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodeDeleteResponseQuoteMember1() !== null || $this->getPromoCodeDeleteResponseQuoteMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodeDeleteResponseQuoteMember1(), $this->getPromoCodeDeleteResponseQuoteMember2());
        }
        return [];
    }

    /**
     * Gets the promoCodeDeleteResponse_quoteMember1 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1
     * @return PromoCodeDeleteResponse_quoteMember1|null
    */
    public function getPromoCodeDeleteResponseQuoteMember1(): ?PromoCodeDeleteResponse_quoteMember1 {
        return $this->promoCodeDeleteResponse_quoteMember1;
    }

    /**
     * Gets the promoCodeDeleteResponse_quoteMember2 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember2
     * @return PromoCodeDeleteResponse_quoteMember2|null
    */
    public function getPromoCodeDeleteResponseQuoteMember2(): ?PromoCodeDeleteResponse_quoteMember2 {
        return $this->promoCodeDeleteResponse_quoteMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPromoCodeDeleteResponseQuoteMember1(), $this->getPromoCodeDeleteResponseQuoteMember2());
    }

    /**
     * Sets the promoCodeDeleteResponse_quoteMember1 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1
     * @param PromoCodeDeleteResponse_quoteMember1|null $value Value to set for the promoCodeDeleteResponse_quoteMember1 property.
    */
    public function setPromoCodeDeleteResponseQuoteMember1(?PromoCodeDeleteResponse_quoteMember1 $value): void {
        $this->promoCodeDeleteResponse_quoteMember1 = $value;
    }

    /**
     * Sets the promoCodeDeleteResponse_quoteMember2 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember2
     * @param PromoCodeDeleteResponse_quoteMember2|null $value Value to set for the promoCodeDeleteResponse_quoteMember2 property.
    */
    public function setPromoCodeDeleteResponseQuoteMember2(?PromoCodeDeleteResponse_quoteMember2 $value): void {
        $this->promoCodeDeleteResponse_quoteMember2 = $value;
    }

}
