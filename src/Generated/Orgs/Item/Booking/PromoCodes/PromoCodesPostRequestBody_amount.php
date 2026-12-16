<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, PromoCodesPostRequestBody_amountMember1
*/
class PromoCodesPostRequestBody_amount implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var PromoCodesPostRequestBody_amountMember1|null $promoCodesPostRequestBody_amountMember1 Composed type representation for type PromoCodesPostRequestBody_amountMember1
    */
    private ?PromoCodesPostRequestBody_amountMember1 $promoCodesPostRequestBody_amountMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_amount
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_amount {
        $result = new PromoCodesPostRequestBody_amount();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setPromoCodesPostRequestBodyAmountMember1(new PromoCodesPostRequestBody_amountMember1());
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
        if ($this->getPromoCodesPostRequestBodyAmountMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyAmountMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodesPostRequestBody_amountMember1 property value. Composed type representation for type PromoCodesPostRequestBody_amountMember1
     * @return PromoCodesPostRequestBody_amountMember1|null
    */
    public function getPromoCodesPostRequestBodyAmountMember1(): ?PromoCodesPostRequestBody_amountMember1 {
        return $this->promoCodesPostRequestBody_amountMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyAmountMember1());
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
     * Sets the promoCodesPostRequestBody_amountMember1 property value. Composed type representation for type PromoCodesPostRequestBody_amountMember1
     * @param PromoCodesPostRequestBody_amountMember1|null $value Value to set for the promoCodesPostRequestBody_amountMember1 property.
    */
    public function setPromoCodesPostRequestBodyAmountMember1(?PromoCodesPostRequestBody_amountMember1 $value): void {
        $this->promoCodesPostRequestBody_amountMember1 = $value;
    }

}
