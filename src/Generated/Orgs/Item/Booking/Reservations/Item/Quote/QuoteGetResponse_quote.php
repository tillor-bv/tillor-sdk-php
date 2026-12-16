<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes QuoteGetResponse_quoteMember1, QuoteGetResponse_quoteMember2
*/
class QuoteGetResponse_quote implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var QuoteGetResponse_quoteMember1|null $quoteGetResponse_quoteMember1 Composed type representation for type QuoteGetResponse_quoteMember1
    */
    private ?QuoteGetResponse_quoteMember1 $quoteGetResponse_quoteMember1 = null;
    
    /**
     * @var QuoteGetResponse_quoteMember2|null $quoteGetResponse_quoteMember2 Composed type representation for type QuoteGetResponse_quoteMember2
    */
    private ?QuoteGetResponse_quoteMember2 $quoteGetResponse_quoteMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse_quote
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse_quote {
        $result = new QuoteGetResponse_quote();
        $result->setQuoteGetResponseQuoteMember1(new QuoteGetResponse_quoteMember1());
        $result->setQuoteGetResponseQuoteMember2(new QuoteGetResponse_quoteMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getQuoteGetResponseQuoteMember1() !== null || $this->getQuoteGetResponseQuoteMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getQuoteGetResponseQuoteMember1(), $this->getQuoteGetResponseQuoteMember2());
        }
        return [];
    }

    /**
     * Gets the quoteGetResponse_quoteMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1
     * @return QuoteGetResponse_quoteMember1|null
    */
    public function getQuoteGetResponseQuoteMember1(): ?QuoteGetResponse_quoteMember1 {
        return $this->quoteGetResponse_quoteMember1;
    }

    /**
     * Gets the quoteGetResponse_quoteMember2 property value. Composed type representation for type QuoteGetResponse_quoteMember2
     * @return QuoteGetResponse_quoteMember2|null
    */
    public function getQuoteGetResponseQuoteMember2(): ?QuoteGetResponse_quoteMember2 {
        return $this->quoteGetResponse_quoteMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getQuoteGetResponseQuoteMember1(), $this->getQuoteGetResponseQuoteMember2());
    }

    /**
     * Sets the quoteGetResponse_quoteMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1
     * @param QuoteGetResponse_quoteMember1|null $value Value to set for the quoteGetResponse_quoteMember1 property.
    */
    public function setQuoteGetResponseQuoteMember1(?QuoteGetResponse_quoteMember1 $value): void {
        $this->quoteGetResponse_quoteMember1 = $value;
    }

    /**
     * Sets the quoteGetResponse_quoteMember2 property value. Composed type representation for type QuoteGetResponse_quoteMember2
     * @param QuoteGetResponse_quoteMember2|null $value Value to set for the quoteGetResponse_quoteMember2 property.
    */
    public function setQuoteGetResponseQuoteMember2(?QuoteGetResponse_quoteMember2 $value): void {
        $this->quoteGetResponse_quoteMember2 = $value;
    }

}
