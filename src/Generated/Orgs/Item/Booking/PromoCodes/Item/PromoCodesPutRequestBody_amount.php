<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, PromoCodesPutRequestBody_amountMember1
*/
class PromoCodesPutRequestBody_amount implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var PromoCodesPutRequestBody_amountMember1|null $promoCodesPutRequestBody_amountMember1 Composed type representation for type PromoCodesPutRequestBody_amountMember1
    */
    private ?PromoCodesPutRequestBody_amountMember1 $promoCodesPutRequestBody_amountMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPutRequestBody_amount
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPutRequestBody_amount {
        $result = new PromoCodesPutRequestBody_amount();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setPromoCodesPutRequestBodyAmountMember1(new PromoCodesPutRequestBody_amountMember1());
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
        if ($this->getPromoCodesPutRequestBodyAmountMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPutRequestBodyAmountMember1());
        }
        return [];
    }

    /**
     * Gets the PromoCodesPutRequestBody_amountMember1 property value. Composed type representation for type PromoCodesPutRequestBody_amountMember1
     * @return PromoCodesPutRequestBody_amountMember1|null
    */
    public function getPromoCodesPutRequestBodyAmountMember1(): ?PromoCodesPutRequestBody_amountMember1 {
        return $this->promoCodesPutRequestBody_amountMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodesPutRequestBodyAmountMember1());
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
     * Sets the PromoCodesPutRequestBody_amountMember1 property value. Composed type representation for type PromoCodesPutRequestBody_amountMember1
     * @param PromoCodesPutRequestBody_amountMember1|null $value Value to set for the PromoCodesPutRequestBody_amountMember1 property.
    */
    public function setPromoCodesPutRequestBodyAmountMember1(?PromoCodesPutRequestBody_amountMember1 $value): void {
        $this->promoCodesPutRequestBody_amountMember1 = $value;
    }

}
