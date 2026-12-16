<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodeDeleteResponse_promoCodeMember1, PromoCodeDeleteResponse_promoCodeMember2
*/
class PromoCodeDeleteResponse_promoCode implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodeDeleteResponse_promoCodeMember1|null $promoCodeDeleteResponse_promoCodeMember1 Composed type representation for type PromoCodeDeleteResponse_promoCodeMember1
    */
    private ?PromoCodeDeleteResponse_promoCodeMember1 $promoCodeDeleteResponse_promoCodeMember1 = null;
    
    /**
     * @var PromoCodeDeleteResponse_promoCodeMember2|null $promoCodeDeleteResponse_promoCodeMember2 Composed type representation for type PromoCodeDeleteResponse_promoCodeMember2
    */
    private ?PromoCodeDeleteResponse_promoCodeMember2 $promoCodeDeleteResponse_promoCodeMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_promoCode
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_promoCode {
        $result = new PromoCodeDeleteResponse_promoCode();
        $result->setPromoCodeDeleteResponsePromoCodeMember1(new PromoCodeDeleteResponse_promoCodeMember1());
        $result->setPromoCodeDeleteResponsePromoCodeMember2(new PromoCodeDeleteResponse_promoCodeMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodeDeleteResponsePromoCodeMember1() !== null || $this->getPromoCodeDeleteResponsePromoCodeMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodeDeleteResponsePromoCodeMember1(), $this->getPromoCodeDeleteResponsePromoCodeMember2());
        }
        return [];
    }

    /**
     * Gets the promoCodeDeleteResponse_promoCodeMember1 property value. Composed type representation for type PromoCodeDeleteResponse_promoCodeMember1
     * @return PromoCodeDeleteResponse_promoCodeMember1|null
    */
    public function getPromoCodeDeleteResponsePromoCodeMember1(): ?PromoCodeDeleteResponse_promoCodeMember1 {
        return $this->promoCodeDeleteResponse_promoCodeMember1;
    }

    /**
     * Gets the promoCodeDeleteResponse_promoCodeMember2 property value. Composed type representation for type PromoCodeDeleteResponse_promoCodeMember2
     * @return PromoCodeDeleteResponse_promoCodeMember2|null
    */
    public function getPromoCodeDeleteResponsePromoCodeMember2(): ?PromoCodeDeleteResponse_promoCodeMember2 {
        return $this->promoCodeDeleteResponse_promoCodeMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getPromoCodeDeleteResponsePromoCodeMember1(), $this->getPromoCodeDeleteResponsePromoCodeMember2());
    }

    /**
     * Sets the promoCodeDeleteResponse_promoCodeMember1 property value. Composed type representation for type PromoCodeDeleteResponse_promoCodeMember1
     * @param PromoCodeDeleteResponse_promoCodeMember1|null $value Value to set for the promoCodeDeleteResponse_promoCodeMember1 property.
    */
    public function setPromoCodeDeleteResponsePromoCodeMember1(?PromoCodeDeleteResponse_promoCodeMember1 $value): void {
        $this->promoCodeDeleteResponse_promoCodeMember1 = $value;
    }

    /**
     * Sets the promoCodeDeleteResponse_promoCodeMember2 property value. Composed type representation for type PromoCodeDeleteResponse_promoCodeMember2
     * @param PromoCodeDeleteResponse_promoCodeMember2|null $value Value to set for the promoCodeDeleteResponse_promoCodeMember2 property.
    */
    public function setPromoCodeDeleteResponsePromoCodeMember2(?PromoCodeDeleteResponse_promoCodeMember2 $value): void {
        $this->promoCodeDeleteResponse_promoCodeMember2 = $value;
    }

}
