<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1, string
*/
class PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1|null $promoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1 Composed type representation for type PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1
    */
    private ?PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1 $promoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom {
        $result = new PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFrom();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodeDeleteResponseQuoteMember1PromoMember1StayFromMember1(new PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodeDeleteResponseQuoteMember1PromoMember1StayFromMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodeDeleteResponseQuoteMember1PromoMember1StayFromMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1
     * @return PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1|null
    */
    public function getPromoCodeDeleteResponseQuoteMember1PromoMember1StayFromMember1(): ?PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1 {
        return $this->promoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodeDeleteResponseQuoteMember1PromoMember1StayFromMember1());
        }
    }

    /**
     * Sets the promoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1
     * @param PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1|null $value Value to set for the promoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1 property.
    */
    public function setPromoCodeDeleteResponseQuoteMember1PromoMember1StayFromMember1(?PromoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1 $value): void {
        $this->promoCodeDeleteResponse_quoteMember1_promoMember1_stayFromMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
