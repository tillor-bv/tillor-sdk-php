<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodesPutRequestBody_stayToMember1, string
*/
class PromoCodesPutRequestBody_stayTo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodesPutRequestBody_stayToMember1|null $promoCodesPutRequestBody_stayToMember1 Composed type representation for type PromoCodesPutRequestBody_stayToMember1
    */
    private ?PromoCodesPutRequestBody_stayToMember1 $promoCodesPutRequestBody_stayToMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPutRequestBody_stayTo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPutRequestBody_stayTo {
        $result = new PromoCodesPutRequestBody_stayTo();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodesPutRequestBodyStayToMember1(new PromoCodesPutRequestBody_stayToMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPutRequestBodyStayToMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPutRequestBodyStayToMember1());
        }
        return [];
    }

    /**
     * Gets the PromoCodesPutRequestBody_stayToMember1 property value. Composed type representation for type PromoCodesPutRequestBody_stayToMember1
     * @return PromoCodesPutRequestBody_stayToMember1|null
    */
    public function getPromoCodesPutRequestBodyStayToMember1(): ?PromoCodesPutRequestBody_stayToMember1 {
        return $this->promoCodesPutRequestBody_stayToMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodesPutRequestBodyStayToMember1());
        }
    }

    /**
     * Sets the PromoCodesPutRequestBody_stayToMember1 property value. Composed type representation for type PromoCodesPutRequestBody_stayToMember1
     * @param PromoCodesPutRequestBody_stayToMember1|null $value Value to set for the PromoCodesPutRequestBody_stayToMember1 property.
    */
    public function setPromoCodesPutRequestBodyStayToMember1(?PromoCodesPutRequestBody_stayToMember1 $value): void {
        $this->promoCodesPutRequestBody_stayToMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
