<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, PromoCodesPostRequestBody_maxNightsMember1
*/
class PromoCodesPostRequestBody_maxNights implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var PromoCodesPostRequestBody_maxNightsMember1|null $promoCodesPostRequestBody_maxNightsMember1 Composed type representation for type PromoCodesPostRequestBody_maxNightsMember1
    */
    private ?PromoCodesPostRequestBody_maxNightsMember1 $promoCodesPostRequestBody_maxNightsMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_maxNights
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_maxNights {
        $result = new PromoCodesPostRequestBody_maxNights();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setPromoCodesPostRequestBodyMaxNightsMember1(new PromoCodesPostRequestBody_maxNightsMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPostRequestBodyMaxNightsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyMaxNightsMember1());
        }
        return [];
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        return $this->integer;
    }

    /**
     * Gets the promoCodesPostRequestBody_maxNightsMember1 property value. Composed type representation for type PromoCodesPostRequestBody_maxNightsMember1
     * @return PromoCodesPostRequestBody_maxNightsMember1|null
    */
    public function getPromoCodesPostRequestBodyMaxNightsMember1(): ?PromoCodesPostRequestBody_maxNightsMember1 {
        return $this->promoCodesPostRequestBody_maxNightsMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyMaxNightsMember1());
        }
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

    /**
     * Sets the promoCodesPostRequestBody_maxNightsMember1 property value. Composed type representation for type PromoCodesPostRequestBody_maxNightsMember1
     * @param PromoCodesPostRequestBody_maxNightsMember1|null $value Value to set for the promoCodesPostRequestBody_maxNightsMember1 property.
    */
    public function setPromoCodesPostRequestBodyMaxNightsMember1(?PromoCodesPostRequestBody_maxNightsMember1 $value): void {
        $this->promoCodesPostRequestBody_maxNightsMember1 = $value;
    }

}
