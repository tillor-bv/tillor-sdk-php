<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes QuoteGetResponse_quoteMember1_promoMember1, QuoteGetResponse_quoteMember1_promoMember2
*/
class QuoteGetResponse_quoteMember1_promo implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var QuoteGetResponse_quoteMember1_promoMember1|null $quoteGetResponse_quoteMember1_promoMember1 Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1
    */
    private ?QuoteGetResponse_quoteMember1_promoMember1 $quoteGetResponse_quoteMember1_promoMember1 = null;
    
    /**
     * @var QuoteGetResponse_quoteMember1_promoMember2|null $quoteGetResponse_quoteMember1_promoMember2 Composed type representation for type QuoteGetResponse_quoteMember1_promoMember2
    */
    private ?QuoteGetResponse_quoteMember1_promoMember2 $quoteGetResponse_quoteMember1_promoMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse_quoteMember1_promo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse_quoteMember1_promo {
        $result = new QuoteGetResponse_quoteMember1_promo();
        $result->setQuoteGetResponseQuoteMember1PromoMember1(new QuoteGetResponse_quoteMember1_promoMember1());
        $result->setQuoteGetResponseQuoteMember1PromoMember2(new QuoteGetResponse_quoteMember1_promoMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getQuoteGetResponseQuoteMember1PromoMember1() !== null || $this->getQuoteGetResponseQuoteMember1PromoMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getQuoteGetResponseQuoteMember1PromoMember1(), $this->getQuoteGetResponseQuoteMember1PromoMember2());
        }
        return [];
    }

    /**
     * Gets the quoteGetResponse_quoteMember1_promoMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1
     * @return QuoteGetResponse_quoteMember1_promoMember1|null
    */
    public function getQuoteGetResponseQuoteMember1PromoMember1(): ?QuoteGetResponse_quoteMember1_promoMember1 {
        return $this->quoteGetResponse_quoteMember1_promoMember1;
    }

    /**
     * Gets the quoteGetResponse_quoteMember1_promoMember2 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember2
     * @return QuoteGetResponse_quoteMember1_promoMember2|null
    */
    public function getQuoteGetResponseQuoteMember1PromoMember2(): ?QuoteGetResponse_quoteMember1_promoMember2 {
        return $this->quoteGetResponse_quoteMember1_promoMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getQuoteGetResponseQuoteMember1PromoMember1(), $this->getQuoteGetResponseQuoteMember1PromoMember2());
    }

    /**
     * Sets the quoteGetResponse_quoteMember1_promoMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1
     * @param QuoteGetResponse_quoteMember1_promoMember1|null $value Value to set for the quoteGetResponse_quoteMember1_promoMember1 property.
    */
    public function setQuoteGetResponseQuoteMember1PromoMember1(?QuoteGetResponse_quoteMember1_promoMember1 $value): void {
        $this->quoteGetResponse_quoteMember1_promoMember1 = $value;
    }

    /**
     * Sets the quoteGetResponse_quoteMember1_promoMember2 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember2
     * @param QuoteGetResponse_quoteMember1_promoMember2|null $value Value to set for the quoteGetResponse_quoteMember1_promoMember2 property.
    */
    public function setQuoteGetResponseQuoteMember1PromoMember2(?QuoteGetResponse_quoteMember1_promoMember2 $value): void {
        $this->quoteGetResponse_quoteMember1_promoMember2 = $value;
    }

}
