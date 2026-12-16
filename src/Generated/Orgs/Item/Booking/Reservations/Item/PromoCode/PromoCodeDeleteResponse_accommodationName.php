<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodeDeleteResponse_accommodationNameMember1, string
*/
class PromoCodeDeleteResponse_accommodationName implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodeDeleteResponse_accommodationNameMember1|null $promoCodeDeleteResponse_accommodationNameMember1 Composed type representation for type PromoCodeDeleteResponse_accommodationNameMember1
    */
    private ?PromoCodeDeleteResponse_accommodationNameMember1 $promoCodeDeleteResponse_accommodationNameMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_accommodationName
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_accommodationName {
        $result = new PromoCodeDeleteResponse_accommodationName();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodeDeleteResponseAccommodationNameMember1(new PromoCodeDeleteResponse_accommodationNameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodeDeleteResponseAccommodationNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodeDeleteResponseAccommodationNameMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodeDeleteResponse_accommodationNameMember1 property value. Composed type representation for type PromoCodeDeleteResponse_accommodationNameMember1
     * @return PromoCodeDeleteResponse_accommodationNameMember1|null
    */
    public function getPromoCodeDeleteResponseAccommodationNameMember1(): ?PromoCodeDeleteResponse_accommodationNameMember1 {
        return $this->promoCodeDeleteResponse_accommodationNameMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodeDeleteResponseAccommodationNameMember1());
        }
    }

    /**
     * Sets the promoCodeDeleteResponse_accommodationNameMember1 property value. Composed type representation for type PromoCodeDeleteResponse_accommodationNameMember1
     * @param PromoCodeDeleteResponse_accommodationNameMember1|null $value Value to set for the promoCodeDeleteResponse_accommodationNameMember1 property.
    */
    public function setPromoCodeDeleteResponseAccommodationNameMember1(?PromoCodeDeleteResponse_accommodationNameMember1 $value): void {
        $this->promoCodeDeleteResponse_accommodationNameMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
