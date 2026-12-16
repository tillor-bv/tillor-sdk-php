<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PromoCodeDeleteResponse_invoiceDisplayIdMember1, string
*/
class PromoCodeDeleteResponse_invoiceDisplayId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PromoCodeDeleteResponse_invoiceDisplayIdMember1|null $promoCodeDeleteResponse_invoiceDisplayIdMember1 Composed type representation for type PromoCodeDeleteResponse_invoiceDisplayIdMember1
    */
    private ?PromoCodeDeleteResponse_invoiceDisplayIdMember1 $promoCodeDeleteResponse_invoiceDisplayIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PromoCodeDeleteResponse_invoiceDisplayId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PromoCodeDeleteResponse_invoiceDisplayId {
        $result = new PromoCodeDeleteResponse_invoiceDisplayId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPromoCodeDeleteResponseInvoiceDisplayIdMember1(new PromoCodeDeleteResponse_invoiceDisplayIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPromoCodeDeleteResponseInvoiceDisplayIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPromoCodeDeleteResponseInvoiceDisplayIdMember1());
        }
        return [];
    }

    /**
     * Gets the promoCodeDeleteResponse_invoiceDisplayIdMember1 property value. Composed type representation for type PromoCodeDeleteResponse_invoiceDisplayIdMember1
     * @return PromoCodeDeleteResponse_invoiceDisplayIdMember1|null
    */
    public function getPromoCodeDeleteResponseInvoiceDisplayIdMember1(): ?PromoCodeDeleteResponse_invoiceDisplayIdMember1 {
        return $this->promoCodeDeleteResponse_invoiceDisplayIdMember1;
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
            $writer->writeObjectValue(null, $this->getPromoCodeDeleteResponseInvoiceDisplayIdMember1());
        }
    }

    /**
     * Sets the promoCodeDeleteResponse_invoiceDisplayIdMember1 property value. Composed type representation for type PromoCodeDeleteResponse_invoiceDisplayIdMember1
     * @param PromoCodeDeleteResponse_invoiceDisplayIdMember1|null $value Value to set for the promoCodeDeleteResponse_invoiceDisplayIdMember1 property.
    */
    public function setPromoCodeDeleteResponseInvoiceDisplayIdMember1(?PromoCodeDeleteResponse_invoiceDisplayIdMember1 $value): void {
        $this->promoCodeDeleteResponse_invoiceDisplayIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
