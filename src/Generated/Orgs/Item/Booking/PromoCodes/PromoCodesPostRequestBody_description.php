<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodesPostRequestBody_descriptionMember1, string
*/
class PromoCodesPostRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodesPostRequestBody_descriptionMember1|null $promoCodesPostRequestBody_descriptionMember1 Composed type representation for type PromoCodesPostRequestBody_descriptionMember1
    */
    private ?PromoCodesPostRequestBody_descriptionMember1 $promoCodesPostRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPostRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPostRequestBody_description {
        $result = new PromoCodesPostRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodesPostRequestBodyDescriptionMember1(new PromoCodesPostRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPostRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPostRequestBodyDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodesPostRequestBody_descriptionMember1 property value. Composed type representation for type PromoCodesPostRequestBody_descriptionMember1
     * @return PromoCodesPostRequestBody_descriptionMember1|null
    */
    public function getPromoCodesPostRequestBodyDescriptionMember1(): ?PromoCodesPostRequestBody_descriptionMember1 {
        return $this->promoCodesPostRequestBody_descriptionMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodesPostRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the promoCodesPostRequestBody_descriptionMember1 property value. Composed type representation for type PromoCodesPostRequestBody_descriptionMember1
     * @param PromoCodesPostRequestBody_descriptionMember1|null $value Value to set for the promoCodesPostRequestBody_descriptionMember1 property.
    */
    public function setPromoCodesPostRequestBodyDescriptionMember1(?PromoCodesPostRequestBody_descriptionMember1 $value): void {
        $this->promoCodesPostRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
