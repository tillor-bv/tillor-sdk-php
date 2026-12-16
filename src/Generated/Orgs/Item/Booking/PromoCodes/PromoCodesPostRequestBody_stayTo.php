<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodesPostRequestBody_stayToMember1, string
*/
class PromoCodesPostRequestBody_stayTo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodesPostRequestBody_stayToMember1|null $promoCodesPostRequestBody_stayToMember1 Composed type representation for type PromoCodesPostRequestBody_stayToMember1
    */
    private ?PromoCodesPostRequestBody_stayToMember1 $promoCodesPostRequestBody_stayToMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_stayTo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_stayTo {
        $result = new PromoCodesPostRequestBody_stayTo();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodesPostRequestBodyStayToMember1(new PromoCodesPostRequestBody_stayToMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPostRequestBodyStayToMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyStayToMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodesPostRequestBody_stayToMember1 property value. Composed type representation for type PromoCodesPostRequestBody_stayToMember1
     * @return PromoCodesPostRequestBody_stayToMember1|null
    */
    public function getPromoCodesPostRequestBodyStayToMember1(): ?PromoCodesPostRequestBody_stayToMember1 {
        return $this->promoCodesPostRequestBody_stayToMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyStayToMember1());
        }
    }

    /**
     * Sets the promoCodesPostRequestBody_stayToMember1 property value. Composed type representation for type PromoCodesPostRequestBody_stayToMember1
     * @param PromoCodesPostRequestBody_stayToMember1|null $value Value to set for the promoCodesPostRequestBody_stayToMember1 property.
    */
    public function setPromoCodesPostRequestBodyStayToMember1(?PromoCodesPostRequestBody_stayToMember1 $value): void {
        $this->promoCodesPostRequestBody_stayToMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
