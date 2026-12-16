<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1, string
*/
class PromoCodePostResponse_quoteMember1_promoMember1_stayFrom implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1|null $promoCodePostResponse_quoteMember1_promoMember1_stayFromMember1 Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1
    */
    private ?PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1 $promoCodePostResponse_quoteMember1_promoMember1_stayFromMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_quoteMember1_promoMember1_stayFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_quoteMember1_promoMember1_stayFrom {
        $result = new PromoCodePostResponse_quoteMember1_promoMember1_stayFrom();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodePostResponseQuoteMember1PromoMember1StayFromMember1(new PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponseQuoteMember1PromoMember1StayFromMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponseQuoteMember1PromoMember1StayFromMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_quoteMember1_promoMember1_stayFromMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1
     * @return PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1|null
    */
    public function getPromoCodePostResponseQuoteMember1PromoMember1StayFromMember1(): ?PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1 {
        return $this->promoCodePostResponse_quoteMember1_promoMember1_stayFromMember1;
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodePostResponseQuoteMember1PromoMember1StayFromMember1());
        }
    }

    /**
     * Sets the promoCodePostResponse_quoteMember1_promoMember1_stayFromMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1
     * @param PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1|null $value Value to set for the promoCodePostResponse_quoteMember1_promoMember1_stayFromMember1 property.
    */
    public function setPromoCodePostResponseQuoteMember1PromoMember1StayFromMember1(?PromoCodePostResponse_quoteMember1_promoMember1_stayFromMember1 $value): void {
        $this->promoCodePostResponse_quoteMember1_promoMember1_stayFromMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
