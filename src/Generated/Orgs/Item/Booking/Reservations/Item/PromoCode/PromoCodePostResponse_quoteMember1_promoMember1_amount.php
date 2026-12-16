<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, PromoCodePostResponse_quoteMember1_promoMember1_amountMember1
*/
class PromoCodePostResponse_quoteMember1_promoMember1_amount implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var PromoCodePostResponse_quoteMember1_promoMember1_amountMember1|null $promoCodePostResponse_quoteMember1_promoMember1_amountMember1 Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember1_amountMember1
    */
    private ?PromoCodePostResponse_quoteMember1_promoMember1_amountMember1 $promoCodePostResponse_quoteMember1_promoMember1_amountMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_quoteMember1_promoMember1_amount
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_quoteMember1_promoMember1_amount {
        $result = new PromoCodePostResponse_quoteMember1_promoMember1_amount();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setPromoCodePostResponseQuoteMember1PromoMember1AmountMember1(new PromoCodePostResponse_quoteMember1_promoMember1_amountMember1());
        }
        return $result;
    }

    /**
     * Gets the double property value. Composed type representation for type float
     * @return float|null
    */
    public function getDouble(): ?float {
        return $this->double;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponseQuoteMember1PromoMember1AmountMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponseQuoteMember1PromoMember1AmountMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_quoteMember1_promoMember1_amountMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember1_amountMember1
     * @return PromoCodePostResponse_quoteMember1_promoMember1_amountMember1|null
    */
    public function getPromoCodePostResponseQuoteMember1PromoMember1AmountMember1(): ?PromoCodePostResponse_quoteMember1_promoMember1_amountMember1 {
        return $this->promoCodePostResponse_quoteMember1_promoMember1_amountMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodePostResponseQuoteMember1PromoMember1AmountMember1());
        }
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

    /**
     * Sets the promoCodePostResponse_quoteMember1_promoMember1_amountMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_promoMember1_amountMember1
     * @param PromoCodePostResponse_quoteMember1_promoMember1_amountMember1|null $value Value to set for the promoCodePostResponse_quoteMember1_promoMember1_amountMember1 property.
    */
    public function setPromoCodePostResponseQuoteMember1PromoMember1AmountMember1(?PromoCodePostResponse_quoteMember1_promoMember1_amountMember1 $value): void {
        $this->promoCodePostResponse_quoteMember1_promoMember1_amountMember1 = $value;
    }

}
