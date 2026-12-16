<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, PromoCodesPostRequestBody_maxUsesMember1
*/
class PromoCodesPostRequestBody_maxUses implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var PromoCodesPostRequestBody_maxUsesMember1|null $promoCodesPostRequestBody_maxUsesMember1 Composed type representation for type PromoCodesPostRequestBody_maxUsesMember1
    */
    private ?PromoCodesPostRequestBody_maxUsesMember1 $promoCodesPostRequestBody_maxUsesMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_maxUses
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_maxUses {
        $result = new PromoCodesPostRequestBody_maxUses();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setPromoCodesPostRequestBodyMaxUsesMember1(new PromoCodesPostRequestBody_maxUsesMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPostRequestBodyMaxUsesMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyMaxUsesMember1());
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
     * Gets the promoCodesPostRequestBody_maxUsesMember1 property value. Composed type representation for type PromoCodesPostRequestBody_maxUsesMember1
     * @return PromoCodesPostRequestBody_maxUsesMember1|null
    */
    public function getPromoCodesPostRequestBodyMaxUsesMember1(): ?PromoCodesPostRequestBody_maxUsesMember1 {
        return $this->promoCodesPostRequestBody_maxUsesMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyMaxUsesMember1());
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
     * Sets the promoCodesPostRequestBody_maxUsesMember1 property value. Composed type representation for type PromoCodesPostRequestBody_maxUsesMember1
     * @param PromoCodesPostRequestBody_maxUsesMember1|null $value Value to set for the promoCodesPostRequestBody_maxUsesMember1 property.
    */
    public function setPromoCodesPostRequestBodyMaxUsesMember1(?PromoCodesPostRequestBody_maxUsesMember1 $value): void {
        $this->promoCodesPostRequestBody_maxUsesMember1 = $value;
    }

}
