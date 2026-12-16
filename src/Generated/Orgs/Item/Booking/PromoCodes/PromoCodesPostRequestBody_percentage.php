<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, PromoCodesPostRequestBody_percentageMember1
*/
class PromoCodesPostRequestBody_percentage implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var PromoCodesPostRequestBody_percentageMember1|null $promoCodesPostRequestBody_percentageMember1 Composed type representation for type PromoCodesPostRequestBody_percentageMember1
    */
    private ?PromoCodesPostRequestBody_percentageMember1 $promoCodesPostRequestBody_percentageMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_percentage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_percentage {
        $result = new PromoCodesPostRequestBody_percentage();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setPromoCodesPostRequestBodyPercentageMember1(new PromoCodesPostRequestBody_percentageMember1());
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
        if ($this->getPromoCodesPostRequestBodyPercentageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyPercentageMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodesPostRequestBody_percentageMember1 property value. Composed type representation for type PromoCodesPostRequestBody_percentageMember1
     * @return PromoCodesPostRequestBody_percentageMember1|null
    */
    public function getPromoCodesPostRequestBodyPercentageMember1(): ?PromoCodesPostRequestBody_percentageMember1 {
        return $this->promoCodesPostRequestBody_percentageMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyPercentageMember1());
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
     * Sets the promoCodesPostRequestBody_percentageMember1 property value. Composed type representation for type PromoCodesPostRequestBody_percentageMember1
     * @param PromoCodesPostRequestBody_percentageMember1|null $value Value to set for the promoCodesPostRequestBody_percentageMember1 property.
    */
    public function setPromoCodesPostRequestBodyPercentageMember1(?PromoCodesPostRequestBody_percentageMember1 $value): void {
        $this->promoCodesPostRequestBody_percentageMember1 = $value;
    }

}
