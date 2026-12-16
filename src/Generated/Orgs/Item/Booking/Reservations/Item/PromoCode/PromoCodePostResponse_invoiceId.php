<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodePostResponse_invoiceIdMember1, string
*/
class PromoCodePostResponse_invoiceId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodePostResponse_invoiceIdMember1|null $promoCodePostResponse_invoiceIdMember1 Composed type representation for type PromoCodePostResponse_invoiceIdMember1
    */
    private ?PromoCodePostResponse_invoiceIdMember1 $promoCodePostResponse_invoiceIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_invoiceId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_invoiceId {
        $result = new PromoCodePostResponse_invoiceId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodePostResponseInvoiceIdMember1(new PromoCodePostResponse_invoiceIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponseInvoiceIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponseInvoiceIdMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_invoiceIdMember1 property value. Composed type representation for type PromoCodePostResponse_invoiceIdMember1
     * @return PromoCodePostResponse_invoiceIdMember1|null
    */
    public function getPromoCodePostResponseInvoiceIdMember1(): ?PromoCodePostResponse_invoiceIdMember1 {
        return $this->promoCodePostResponse_invoiceIdMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodePostResponseInvoiceIdMember1());
        }
    }

    /**
     * Sets the promoCodePostResponse_invoiceIdMember1 property value. Composed type representation for type PromoCodePostResponse_invoiceIdMember1
     * @param PromoCodePostResponse_invoiceIdMember1|null $value Value to set for the promoCodePostResponse_invoiceIdMember1 property.
    */
    public function setPromoCodePostResponseInvoiceIdMember1(?PromoCodePostResponse_invoiceIdMember1 $value): void {
        $this->promoCodePostResponse_invoiceIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
