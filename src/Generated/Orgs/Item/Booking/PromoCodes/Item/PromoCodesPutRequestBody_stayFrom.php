<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodesPutRequestBody_stayFromMember1, string
*/
class PromoCodesPutRequestBody_stayFrom implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodesPutRequestBody_stayFromMember1|null $promoCodesPutRequestBody_stayFromMember1 Composed type representation for type PromoCodesPutRequestBody_stayFromMember1
    */
    private ?PromoCodesPutRequestBody_stayFromMember1 $promoCodesPutRequestBody_stayFromMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPutRequestBody_stayFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPutRequestBody_stayFrom {
        $result = new PromoCodesPutRequestBody_stayFrom();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodesPutRequestBodyStayFromMember1(new PromoCodesPutRequestBody_stayFromMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPutRequestBodyStayFromMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPutRequestBodyStayFromMember1());
        }
        return [];
    }

    /**
     * Gets the PromoCodesPutRequestBody_stayFromMember1 property value. Composed type representation for type PromoCodesPutRequestBody_stayFromMember1
     * @return PromoCodesPutRequestBody_stayFromMember1|null
    */
    public function getPromoCodesPutRequestBodyStayFromMember1(): ?PromoCodesPutRequestBody_stayFromMember1 {
        return $this->promoCodesPutRequestBody_stayFromMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodesPutRequestBodyStayFromMember1());
        }
    }

    /**
     * Sets the PromoCodesPutRequestBody_stayFromMember1 property value. Composed type representation for type PromoCodesPutRequestBody_stayFromMember1
     * @param PromoCodesPutRequestBody_stayFromMember1|null $value Value to set for the PromoCodesPutRequestBody_stayFromMember1 property.
    */
    public function setPromoCodesPutRequestBodyStayFromMember1(?PromoCodesPutRequestBody_stayFromMember1 $value): void {
        $this->promoCodesPutRequestBody_stayFromMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
