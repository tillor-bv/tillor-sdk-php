<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes QuoteGetResponse_promoCodeMember1, QuoteGetResponse_promoCodeMember2
*/
class QuoteGetResponse_promoCode implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var QuoteGetResponse_promoCodeMember1|null $quoteGetResponse_promoCodeMember1 Composed type representation for type QuoteGetResponse_promoCodeMember1
    */
    private ?QuoteGetResponse_promoCodeMember1 $quoteGetResponse_promoCodeMember1 = null;
    
    /**
     * @var QuoteGetResponse_promoCodeMember2|null $quoteGetResponse_promoCodeMember2 Composed type representation for type QuoteGetResponse_promoCodeMember2
    */
    private ?QuoteGetResponse_promoCodeMember2 $quoteGetResponse_promoCodeMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse_promoCode
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse_promoCode {
        $result = new QuoteGetResponse_promoCode();
        $result->setQuoteGetResponsePromoCodeMember1(new QuoteGetResponse_promoCodeMember1());
        $result->setQuoteGetResponsePromoCodeMember2(new QuoteGetResponse_promoCodeMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getQuoteGetResponsePromoCodeMember1() !== null || $this->getQuoteGetResponsePromoCodeMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getQuoteGetResponsePromoCodeMember1(), $this->getQuoteGetResponsePromoCodeMember2());
        }
        return [];
    }

    /**
     * Gets the quoteGetResponse_promoCodeMember1 property value. Composed type representation for type QuoteGetResponse_promoCodeMember1
     * @return QuoteGetResponse_promoCodeMember1|null
    */
    public function getQuoteGetResponsePromoCodeMember1(): ?QuoteGetResponse_promoCodeMember1 {
        return $this->quoteGetResponse_promoCodeMember1;
    }

    /**
     * Gets the quoteGetResponse_promoCodeMember2 property value. Composed type representation for type QuoteGetResponse_promoCodeMember2
     * @return QuoteGetResponse_promoCodeMember2|null
    */
    public function getQuoteGetResponsePromoCodeMember2(): ?QuoteGetResponse_promoCodeMember2 {
        return $this->quoteGetResponse_promoCodeMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getQuoteGetResponsePromoCodeMember1(), $this->getQuoteGetResponsePromoCodeMember2());
    }

    /**
     * Sets the quoteGetResponse_promoCodeMember1 property value. Composed type representation for type QuoteGetResponse_promoCodeMember1
     * @param QuoteGetResponse_promoCodeMember1|null $value Value to set for the quoteGetResponse_promoCodeMember1 property.
    */
    public function setQuoteGetResponsePromoCodeMember1(?QuoteGetResponse_promoCodeMember1 $value): void {
        $this->quoteGetResponse_promoCodeMember1 = $value;
    }

    /**
     * Sets the quoteGetResponse_promoCodeMember2 property value. Composed type representation for type QuoteGetResponse_promoCodeMember2
     * @param QuoteGetResponse_promoCodeMember2|null $value Value to set for the quoteGetResponse_promoCodeMember2 property.
    */
    public function setQuoteGetResponsePromoCodeMember2(?QuoteGetResponse_promoCodeMember2 $value): void {
        $this->quoteGetResponse_promoCodeMember2 = $value;
    }

}
