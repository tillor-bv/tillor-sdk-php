<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodesPostRequestBody_validFromMember1, string
*/
class PromoCodesPostRequestBody_validFrom implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodesPostRequestBody_validFromMember1|null $promoCodesPostRequestBody_validFromMember1 Composed type representation for type PromoCodesPostRequestBody_validFromMember1
    */
    private ?PromoCodesPostRequestBody_validFromMember1 $promoCodesPostRequestBody_validFromMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_validFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_validFrom {
        $result = new PromoCodesPostRequestBody_validFrom();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodesPostRequestBodyValidFromMember1(new PromoCodesPostRequestBody_validFromMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPostRequestBodyValidFromMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyValidFromMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodesPostRequestBody_validFromMember1 property value. Composed type representation for type PromoCodesPostRequestBody_validFromMember1
     * @return PromoCodesPostRequestBody_validFromMember1|null
    */
    public function getPromoCodesPostRequestBodyValidFromMember1(): ?PromoCodesPostRequestBody_validFromMember1 {
        return $this->promoCodesPostRequestBody_validFromMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyValidFromMember1());
        }
    }

    /**
     * Sets the promoCodesPostRequestBody_validFromMember1 property value. Composed type representation for type PromoCodesPostRequestBody_validFromMember1
     * @param PromoCodesPostRequestBody_validFromMember1|null $value Value to set for the promoCodesPostRequestBody_validFromMember1 property.
    */
    public function setPromoCodesPostRequestBodyValidFromMember1(?PromoCodesPostRequestBody_validFromMember1 $value): void {
        $this->promoCodesPostRequestBody_validFromMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
