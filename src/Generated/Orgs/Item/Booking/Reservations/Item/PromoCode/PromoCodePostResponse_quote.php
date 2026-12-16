<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodePostResponse_quoteMember1, PromoCodePostResponse_quoteMember2
*/
class PromoCodePostResponse_quote implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodePostResponse_quoteMember1|null $promoCodePostResponse_quoteMember1 Composed type representation for type PromoCodePostResponse_quoteMember1
    */
    private ?PromoCodePostResponse_quoteMember1 $promoCodePostResponse_quoteMember1 = null;
    
    /**
     * @var PromoCodePostResponse_quoteMember2|null $promoCodePostResponse_quoteMember2 Composed type representation for type PromoCodePostResponse_quoteMember2
    */
    private ?PromoCodePostResponse_quoteMember2 $promoCodePostResponse_quoteMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_quote
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_quote {
        $result = new PromoCodePostResponse_quote();
        $result->setPromoCodePostResponseQuoteMember1(new PromoCodePostResponse_quoteMember1());
        $result->setPromoCodePostResponseQuoteMember2(new PromoCodePostResponse_quoteMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponseQuoteMember1() !== null || $this->getPromoCodePostResponseQuoteMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponseQuoteMember1(), $this->getPromoCodePostResponseQuoteMember2());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_quoteMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1
     * @return PromoCodePostResponse_quoteMember1|null
    */
    public function getPromoCodePostResponseQuoteMember1(): ?PromoCodePostResponse_quoteMember1 {
        return $this->promoCodePostResponse_quoteMember1;
    }

    /**
     * Gets the promoCodePostResponse_quoteMember2 property value. Composed type representation for type PromoCodePostResponse_quoteMember2
     * @return PromoCodePostResponse_quoteMember2|null
    */
    public function getPromoCodePostResponseQuoteMember2(): ?PromoCodePostResponse_quoteMember2 {
        return $this->promoCodePostResponse_quoteMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPromoCodePostResponseQuoteMember1(), $this->getPromoCodePostResponseQuoteMember2());
    }

    /**
     * Sets the promoCodePostResponse_quoteMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1
     * @param PromoCodePostResponse_quoteMember1|null $value Value to set for the promoCodePostResponse_quoteMember1 property.
    */
    public function setPromoCodePostResponseQuoteMember1(?PromoCodePostResponse_quoteMember1 $value): void {
        $this->promoCodePostResponse_quoteMember1 = $value;
    }

    /**
     * Sets the promoCodePostResponse_quoteMember2 property value. Composed type representation for type PromoCodePostResponse_quoteMember2
     * @param PromoCodePostResponse_quoteMember2|null $value Value to set for the promoCodePostResponse_quoteMember2 property.
    */
    public function setPromoCodePostResponseQuoteMember2(?PromoCodePostResponse_quoteMember2 $value): void {
        $this->promoCodePostResponse_quoteMember2 = $value;
    }

}
