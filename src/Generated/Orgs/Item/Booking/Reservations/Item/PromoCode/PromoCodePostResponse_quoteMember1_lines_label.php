<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodePostResponse_quoteMember1_lines_labelMember1, string
*/
class PromoCodePostResponse_quoteMember1_lines_label implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodePostResponse_quoteMember1_lines_labelMember1|null $promoCodePostResponse_quoteMember1_lines_labelMember1 Composed type representation for type PromoCodePostResponse_quoteMember1_lines_labelMember1
    */
    private ?PromoCodePostResponse_quoteMember1_lines_labelMember1 $promoCodePostResponse_quoteMember1_lines_labelMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_quoteMember1_lines_label
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_quoteMember1_lines_label {
        $result = new PromoCodePostResponse_quoteMember1_lines_label();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodePostResponseQuoteMember1LinesLabelMember1(new PromoCodePostResponse_quoteMember1_lines_labelMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponseQuoteMember1LinesLabelMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponseQuoteMember1LinesLabelMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_quoteMember1_lines_labelMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_lines_labelMember1
     * @return PromoCodePostResponse_quoteMember1_lines_labelMember1|null
    */
    public function getPromoCodePostResponseQuoteMember1LinesLabelMember1(): ?PromoCodePostResponse_quoteMember1_lines_labelMember1 {
        return $this->promoCodePostResponse_quoteMember1_lines_labelMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodePostResponseQuoteMember1LinesLabelMember1());
        }
    }

    /**
     * Sets the promoCodePostResponse_quoteMember1_lines_labelMember1 property value. Composed type representation for type PromoCodePostResponse_quoteMember1_lines_labelMember1
     * @param PromoCodePostResponse_quoteMember1_lines_labelMember1|null $value Value to set for the promoCodePostResponse_quoteMember1_lines_labelMember1 property.
    */
    public function setPromoCodePostResponseQuoteMember1LinesLabelMember1(?PromoCodePostResponse_quoteMember1_lines_labelMember1 $value): void {
        $this->promoCodePostResponse_quoteMember1_lines_labelMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
