<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodePostResponse_invoiceDisplayIdMember1, string
*/
class PromoCodePostResponse_invoiceDisplayId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodePostResponse_invoiceDisplayIdMember1|null $promoCodePostResponse_invoiceDisplayIdMember1 Composed type representation for type PromoCodePostResponse_invoiceDisplayIdMember1
    */
    private ?PromoCodePostResponse_invoiceDisplayIdMember1 $promoCodePostResponse_invoiceDisplayIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodePostResponse_invoiceDisplayId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodePostResponse_invoiceDisplayId {
        $result = new PromoCodePostResponse_invoiceDisplayId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodePostResponseInvoiceDisplayIdMember1(new PromoCodePostResponse_invoiceDisplayIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodePostResponseInvoiceDisplayIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodePostResponseInvoiceDisplayIdMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodePostResponse_invoiceDisplayIdMember1 property value. Composed type representation for type PromoCodePostResponse_invoiceDisplayIdMember1
     * @return PromoCodePostResponse_invoiceDisplayIdMember1|null
    */
    public function getPromoCodePostResponseInvoiceDisplayIdMember1(): ?PromoCodePostResponse_invoiceDisplayIdMember1 {
        return $this->promoCodePostResponse_invoiceDisplayIdMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodePostResponseInvoiceDisplayIdMember1());
        }
    }

    /**
     * Sets the promoCodePostResponse_invoiceDisplayIdMember1 property value. Composed type representation for type PromoCodePostResponse_invoiceDisplayIdMember1
     * @param PromoCodePostResponse_invoiceDisplayIdMember1|null $value Value to set for the promoCodePostResponse_invoiceDisplayIdMember1 property.
    */
    public function setPromoCodePostResponseInvoiceDisplayIdMember1(?PromoCodePostResponse_invoiceDisplayIdMember1 $value): void {
        $this->promoCodePostResponse_invoiceDisplayIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
