<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, PromoCodesPutRequestBody_percentageMember1
*/
class PromoCodesPutRequestBody_percentage implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var PromoCodesPutRequestBody_percentageMember1|null $promoCodesPutRequestBody_percentageMember1 Composed type representation for type PromoCodesPutRequestBody_percentageMember1
    */
    private ?PromoCodesPutRequestBody_percentageMember1 $promoCodesPutRequestBody_percentageMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPutRequestBody_percentage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPutRequestBody_percentage {
        $result = new PromoCodesPutRequestBody_percentage();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setPromoCodesPutRequestBodyPercentageMember1(new PromoCodesPutRequestBody_percentageMember1());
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
        if ($this->getPromoCodesPutRequestBodyPercentageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPutRequestBodyPercentageMember1());
        }
        return [];
    }

    /**
     * Gets the PromoCodesPutRequestBody_percentageMember1 property value. Composed type representation for type PromoCodesPutRequestBody_percentageMember1
     * @return PromoCodesPutRequestBody_percentageMember1|null
    */
    public function getPromoCodesPutRequestBodyPercentageMember1(): ?PromoCodesPutRequestBody_percentageMember1 {
        return $this->promoCodesPutRequestBody_percentageMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodesPutRequestBodyPercentageMember1());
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
     * Sets the PromoCodesPutRequestBody_percentageMember1 property value. Composed type representation for type PromoCodesPutRequestBody_percentageMember1
     * @param PromoCodesPutRequestBody_percentageMember1|null $value Value to set for the PromoCodesPutRequestBody_percentageMember1 property.
    */
    public function setPromoCodesPutRequestBodyPercentageMember1(?PromoCodesPutRequestBody_percentageMember1 $value): void {
        $this->promoCodesPutRequestBody_percentageMember1 = $value;
    }

}
