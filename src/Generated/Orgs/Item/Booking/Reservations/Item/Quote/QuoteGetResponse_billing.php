<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes QuoteGetResponse_billingMember1, QuoteGetResponse_billingMember2
*/
class QuoteGetResponse_billing implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var QuoteGetResponse_billingMember1|null $quoteGetResponse_billingMember1 Composed type representation for type QuoteGetResponse_billingMember1
    */
    private ?QuoteGetResponse_billingMember1 $quoteGetResponse_billingMember1 = null;
    
    /**
     * @var QuoteGetResponse_billingMember2|null $quoteGetResponse_billingMember2 Composed type representation for type QuoteGetResponse_billingMember2
    */
    private ?QuoteGetResponse_billingMember2 $quoteGetResponse_billingMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse_billing
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse_billing {
        $result = new QuoteGetResponse_billing();
        $result->setQuoteGetResponseBillingMember1(new QuoteGetResponse_billingMember1());
        $result->setQuoteGetResponseBillingMember2(new QuoteGetResponse_billingMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getQuoteGetResponseBillingMember1() !== null || $this->getQuoteGetResponseBillingMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getQuoteGetResponseBillingMember1(), $this->getQuoteGetResponseBillingMember2());
        }
        return [];
    }

    /**
     * Gets the quoteGetResponse_billingMember1 property value. Composed type representation for type QuoteGetResponse_billingMember1
     * @return QuoteGetResponse_billingMember1|null
    */
    public function getQuoteGetResponseBillingMember1(): ?QuoteGetResponse_billingMember1 {
        return $this->quoteGetResponse_billingMember1;
    }

    /**
     * Gets the quoteGetResponse_billingMember2 property value. Composed type representation for type QuoteGetResponse_billingMember2
     * @return QuoteGetResponse_billingMember2|null
    */
    public function getQuoteGetResponseBillingMember2(): ?QuoteGetResponse_billingMember2 {
        return $this->quoteGetResponse_billingMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getQuoteGetResponseBillingMember1(), $this->getQuoteGetResponseBillingMember2());
    }

    /**
     * Sets the quoteGetResponse_billingMember1 property value. Composed type representation for type QuoteGetResponse_billingMember1
     * @param QuoteGetResponse_billingMember1|null $value Value to set for the quoteGetResponse_billingMember1 property.
    */
    public function setQuoteGetResponseBillingMember1(?QuoteGetResponse_billingMember1 $value): void {
        $this->quoteGetResponse_billingMember1 = $value;
    }

    /**
     * Sets the quoteGetResponse_billingMember2 property value. Composed type representation for type QuoteGetResponse_billingMember2
     * @param QuoteGetResponse_billingMember2|null $value Value to set for the quoteGetResponse_billingMember2 property.
    */
    public function setQuoteGetResponseBillingMember2(?QuoteGetResponse_billingMember2 $value): void {
        $this->quoteGetResponse_billingMember2 = $value;
    }

}
