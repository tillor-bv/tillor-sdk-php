<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodePostResponse_promoCodeMember1, PromoCodePostResponse_promoCodeMember2
*/
class PromoCodePostResponse_promoCode implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodePostResponse_promoCodeMember1|null $promoCodePostResponse_promoCodeMember1 Composed type representation for type PromoCodePostResponse_promoCodeMember1
    */
    private ?PromoCodePostResponse_promoCodeMember1 $promoCodePostResponse_promoCodeMember1 = null;
    
    /**
     * @var PromoCodePostResponse_promoCodeMember2|null $promoCodePostResponse_promoCodeMember2 Composed type representation for type PromoCodePostResponse_promoCodeMember2
    */
    private ?PromoCodePostResponse_promoCodeMember2 $promoCodePostResponse_promoCodeMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_promoCode
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_promoCode {
        $result = new PromoCodePostResponse_promoCode();
        $result->setPromoCodePostResponsePromoCodeMember1(new PromoCodePostResponse_promoCodeMember1());
        $result->setPromoCodePostResponsePromoCodeMember2(new PromoCodePostResponse_promoCodeMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponsePromoCodeMember1() !== null || $this->getPromoCodePostResponsePromoCodeMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponsePromoCodeMember1(), $this->getPromoCodePostResponsePromoCodeMember2());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_promoCodeMember1 property value. Composed type representation for type PromoCodePostResponse_promoCodeMember1
     * @return PromoCodePostResponse_promoCodeMember1|null
    */
    public function getPromoCodePostResponsePromoCodeMember1(): ?PromoCodePostResponse_promoCodeMember1 {
        return $this->promoCodePostResponse_promoCodeMember1;
    }

    /**
     * Gets the promoCodePostResponse_promoCodeMember2 property value. Composed type representation for type PromoCodePostResponse_promoCodeMember2
     * @return PromoCodePostResponse_promoCodeMember2|null
    */
    public function getPromoCodePostResponsePromoCodeMember2(): ?PromoCodePostResponse_promoCodeMember2 {
        return $this->promoCodePostResponse_promoCodeMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPromoCodePostResponsePromoCodeMember1(), $this->getPromoCodePostResponsePromoCodeMember2());
    }

    /**
     * Sets the promoCodePostResponse_promoCodeMember1 property value. Composed type representation for type PromoCodePostResponse_promoCodeMember1
     * @param PromoCodePostResponse_promoCodeMember1|null $value Value to set for the promoCodePostResponse_promoCodeMember1 property.
    */
    public function setPromoCodePostResponsePromoCodeMember1(?PromoCodePostResponse_promoCodeMember1 $value): void {
        $this->promoCodePostResponse_promoCodeMember1 = $value;
    }

    /**
     * Sets the promoCodePostResponse_promoCodeMember2 property value. Composed type representation for type PromoCodePostResponse_promoCodeMember2
     * @param PromoCodePostResponse_promoCodeMember2|null $value Value to set for the promoCodePostResponse_promoCodeMember2 property.
    */
    public function setPromoCodePostResponsePromoCodeMember2(?PromoCodePostResponse_promoCodeMember2 $value): void {
        $this->promoCodePostResponse_promoCodeMember2 = $value;
    }

}
