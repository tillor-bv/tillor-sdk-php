<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1, string
*/
class QuoteGetResponse_quoteMember1_promoMember1_stayFrom implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1|null $quoteGetResponse_quoteMember1_promoMember1_stayFromMember1 Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1
    */
    private ?QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1 $quoteGetResponse_quoteMember1_promoMember1_stayFromMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse_quoteMember1_promoMember1_stayFrom
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse_quoteMember1_promoMember1_stayFrom {
        $result = new QuoteGetResponse_quoteMember1_promoMember1_stayFrom();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setQuoteGetResponseQuoteMember1PromoMember1StayFromMember1(new QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getQuoteGetResponseQuoteMember1PromoMember1StayFromMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getQuoteGetResponseQuoteMember1PromoMember1StayFromMember1());
        }
        return [];
    }

    /**
     * Gets the quoteGetResponse_quoteMember1_promoMember1_stayFromMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1
     * @return QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1|null
    */
    public function getQuoteGetResponseQuoteMember1PromoMember1StayFromMember1(): ?QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1 {
        return $this->quoteGetResponse_quoteMember1_promoMember1_stayFromMember1;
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
            $writer->writeObjectValue(null, $this->getQuoteGetResponseQuoteMember1PromoMember1StayFromMember1());
        }
    }

    /**
     * Sets the quoteGetResponse_quoteMember1_promoMember1_stayFromMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1
     * @param QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1|null $value Value to set for the quoteGetResponse_quoteMember1_promoMember1_stayFromMember1 property.
    */
    public function setQuoteGetResponseQuoteMember1PromoMember1StayFromMember1(?QuoteGetResponse_quoteMember1_promoMember1_stayFromMember1 $value): void {
        $this->quoteGetResponse_quoteMember1_promoMember1_stayFromMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
