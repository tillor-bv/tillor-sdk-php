<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes float, QuoteGetResponse_quoteMember1_promoMember1_percentageMember1
*/
class QuoteGetResponse_quoteMember1_promoMember1_percentage implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * @var QuoteGetResponse_quoteMember1_promoMember1_percentageMember1|null $quoteGetResponse_quoteMember1_promoMember1_percentageMember1 Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1_percentageMember1
    */
    private ?QuoteGetResponse_quoteMember1_promoMember1_percentageMember1 $quoteGetResponse_quoteMember1_promoMember1_percentageMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse_quoteMember1_promoMember1_percentage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse_quoteMember1_promoMember1_percentage {
        $result = new QuoteGetResponse_quoteMember1_promoMember1_percentage();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setQuoteGetResponseQuoteMember1PromoMember1PercentageMember1(new QuoteGetResponse_quoteMember1_promoMember1_percentageMember1());
        }
        return $result;
    }

    /**
     * Gets the double property value. Composed type representation for type float
     * @return float|null
    */
    public function getDouble(): ?float {
        return $this->double;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getQuoteGetResponseQuoteMember1PromoMember1PercentageMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getQuoteGetResponseQuoteMember1PromoMember1PercentageMember1());
        }
        return [];
    }

    /**
     * Gets the quoteGetResponse_quoteMember1_promoMember1_percentageMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1_percentageMember1
     * @return QuoteGetResponse_quoteMember1_promoMember1_percentageMember1|null
    */
    public function getQuoteGetResponseQuoteMember1PromoMember1PercentageMember1(): ?QuoteGetResponse_quoteMember1_promoMember1_percentageMember1 {
        return $this->quoteGetResponse_quoteMember1_promoMember1_percentageMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getQuoteGetResponseQuoteMember1PromoMember1PercentageMember1());
        }
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

    /**
     * Sets the quoteGetResponse_quoteMember1_promoMember1_percentageMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1_percentageMember1
     * @param QuoteGetResponse_quoteMember1_promoMember1_percentageMember1|null $value Value to set for the quoteGetResponse_quoteMember1_promoMember1_percentageMember1 property.
    */
    public function setQuoteGetResponseQuoteMember1PromoMember1PercentageMember1(?QuoteGetResponse_quoteMember1_promoMember1_percentageMember1 $value): void {
        $this->quoteGetResponse_quoteMember1_promoMember1_percentageMember1 = $value;
    }

}
