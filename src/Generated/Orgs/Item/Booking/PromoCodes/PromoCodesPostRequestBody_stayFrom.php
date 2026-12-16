<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodesPostRequestBody_stayFromMember1, string
*/
class PromoCodesPostRequestBody_stayFrom implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodesPostRequestBody_stayFromMember1|null $promoCodesPostRequestBody_stayFromMember1 Composed type representation for type PromoCodesPostRequestBody_stayFromMember1
    */
    private ?PromoCodesPostRequestBody_stayFromMember1 $promoCodesPostRequestBody_stayFromMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_stayFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_stayFrom {
        $result = new PromoCodesPostRequestBody_stayFrom();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodesPostRequestBodyStayFromMember1(new PromoCodesPostRequestBody_stayFromMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPostRequestBodyStayFromMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyStayFromMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodesPostRequestBody_stayFromMember1 property value. Composed type representation for type PromoCodesPostRequestBody_stayFromMember1
     * @return PromoCodesPostRequestBody_stayFromMember1|null
    */
    public function getPromoCodesPostRequestBodyStayFromMember1(): ?PromoCodesPostRequestBody_stayFromMember1 {
        return $this->promoCodesPostRequestBody_stayFromMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyStayFromMember1());
        }
    }

    /**
     * Sets the promoCodesPostRequestBody_stayFromMember1 property value. Composed type representation for type PromoCodesPostRequestBody_stayFromMember1
     * @param PromoCodesPostRequestBody_stayFromMember1|null $value Value to set for the promoCodesPostRequestBody_stayFromMember1 property.
    */
    public function setPromoCodesPostRequestBodyStayFromMember1(?PromoCodesPostRequestBody_stayFromMember1 $value): void {
        $this->promoCodesPostRequestBody_stayFromMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
