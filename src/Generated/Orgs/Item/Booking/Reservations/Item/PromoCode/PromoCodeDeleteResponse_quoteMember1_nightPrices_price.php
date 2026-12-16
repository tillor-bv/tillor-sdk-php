<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1
*/
class PromoCodeDeleteResponse_quoteMember1_nightPrices_price implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1|null $promoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1 Composed type representation for type PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1
    */
    private ?PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1 $promoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_quoteMember1_nightPrices_price
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_quoteMember1_nightPrices_price {
        $result = new PromoCodeDeleteResponse_quoteMember1_nightPrices_price();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setPromoCodeDeleteResponseQuoteMember1NightPricesPriceMember1(new PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1());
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
        if ($this->getPromoCodeDeleteResponseQuoteMember1NightPricesPriceMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodeDeleteResponseQuoteMember1NightPricesPriceMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1
     * @return PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1|null
    */
    public function getPromoCodeDeleteResponseQuoteMember1NightPricesPriceMember1(): ?PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1 {
        return $this->promoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodeDeleteResponseQuoteMember1NightPricesPriceMember1());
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
     * Sets the promoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1 property value. Composed type representation for type PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1
     * @param PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1|null $value Value to set for the promoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1 property.
    */
    public function setPromoCodeDeleteResponseQuoteMember1NightPricesPriceMember1(?PromoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1 $value): void {
        $this->promoCodeDeleteResponse_quoteMember1_nightPrices_priceMember1 = $value;
    }

}
