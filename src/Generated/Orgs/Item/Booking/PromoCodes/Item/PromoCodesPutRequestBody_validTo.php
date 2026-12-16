<?php

namespace Tillor\Generated\Orgs\Item\Booking\PromoCodes\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodesPutRequestBody_validToMember1, string
*/
class PromoCodesPutRequestBody_validTo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodesPutRequestBody_validToMember1|null $promoCodesPutRequestBody_validToMember1 Composed type representation for type PromoCodesPutRequestBody_validToMember1
    */
    private ?PromoCodesPutRequestBody_validToMember1 $promoCodesPutRequestBody_validToMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodesPutRequestBody_validTo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodesPutRequestBody_validTo {
        $result = new PromoCodesPutRequestBody_validTo();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodesPutRequestBodyValidToMember1(new PromoCodesPutRequestBody_validToMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodesPutRequestBodyValidToMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodesPutRequestBodyValidToMember1());
        }
        return [];
    }

    /**
     * Gets the PromoCodesPutRequestBody_validToMember1 property value. Composed type representation for type PromoCodesPutRequestBody_validToMember1
     * @return PromoCodesPutRequestBody_validToMember1|null
    */
    public function getPromoCodesPutRequestBodyValidToMember1(): ?PromoCodesPutRequestBody_validToMember1 {
        return $this->promoCodesPutRequestBody_validToMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodesPutRequestBodyValidToMember1());
        }
    }

    /**
     * Sets the PromoCodesPutRequestBody_validToMember1 property value. Composed type representation for type PromoCodesPutRequestBody_validToMember1
     * @param PromoCodesPutRequestBody_validToMember1|null $value Value to set for the PromoCodesPutRequestBody_validToMember1 property.
    */
    public function setPromoCodesPutRequestBodyValidToMember1(?PromoCodesPutRequestBody_validToMember1 $value): void {
        $this->promoCodesPutRequestBody_validToMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
