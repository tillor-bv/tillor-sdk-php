<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodesPostRequestBody_validToMember1, string
*/
class PromoCodesPostRequestBody_validTo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodesPostRequestBody_validToMember1|null $promoCodesPostRequestBody_validToMember1 Composed type representation for type PromoCodesPostRequestBody_validToMember1
    */
    private ?PromoCodesPostRequestBody_validToMember1 $promoCodesPostRequestBody_validToMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_validTo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_validTo {
        $result = new PromoCodesPostRequestBody_validTo();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodesPostRequestBodyValidToMember1(new PromoCodesPostRequestBody_validToMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPostRequestBodyValidToMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyValidToMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodesPostRequestBody_validToMember1 property value. Composed type representation for type PromoCodesPostRequestBody_validToMember1
     * @return PromoCodesPostRequestBody_validToMember1|null
    */
    public function getPromoCodesPostRequestBodyValidToMember1(): ?PromoCodesPostRequestBody_validToMember1 {
        return $this->promoCodesPostRequestBody_validToMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyValidToMember1());
        }
    }

    /**
     * Sets the promoCodesPostRequestBody_validToMember1 property value. Composed type representation for type PromoCodesPostRequestBody_validToMember1
     * @param PromoCodesPostRequestBody_validToMember1|null $value Value to set for the promoCodesPostRequestBody_validToMember1 property.
    */
    public function setPromoCodesPostRequestBodyValidToMember1(?PromoCodesPostRequestBody_validToMember1 $value): void {
        $this->promoCodesPostRequestBody_validToMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
