<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, PromoCodesPutRequestBody_maxNightsMember1
*/
class PromoCodesPutRequestBody_maxNights implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var PromoCodesPutRequestBody_maxNightsMember1|null $promoCodesPutRequestBody_maxNightsMember1 Composed type representation for type PromoCodesPutRequestBody_maxNightsMember1
    */
    private ?PromoCodesPutRequestBody_maxNightsMember1 $promoCodesPutRequestBody_maxNightsMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPutRequestBody_maxNights
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPutRequestBody_maxNights {
        $result = new PromoCodesPutRequestBody_maxNights();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setPromoCodesPutRequestBodyMaxNightsMember1(new PromoCodesPutRequestBody_maxNightsMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPutRequestBodyMaxNightsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPutRequestBodyMaxNightsMember1());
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
     * Gets the PromoCodesPutRequestBody_maxNightsMember1 property value. Composed type representation for type PromoCodesPutRequestBody_maxNightsMember1
     * @return PromoCodesPutRequestBody_maxNightsMember1|null
    */
    public function getPromoCodesPutRequestBodyMaxNightsMember1(): ?PromoCodesPutRequestBody_maxNightsMember1 {
        return $this->promoCodesPutRequestBody_maxNightsMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodesPutRequestBodyMaxNightsMember1());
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
     * Sets the PromoCodesPutRequestBody_maxNightsMember1 property value. Composed type representation for type PromoCodesPutRequestBody_maxNightsMember1
     * @param PromoCodesPutRequestBody_maxNightsMember1|null $value Value to set for the PromoCodesPutRequestBody_maxNightsMember1 property.
    */
    public function setPromoCodesPutRequestBodyMaxNightsMember1(?PromoCodesPutRequestBody_maxNightsMember1 $value): void {
        $this->promoCodesPutRequestBody_maxNightsMember1 = $value;
    }

}
