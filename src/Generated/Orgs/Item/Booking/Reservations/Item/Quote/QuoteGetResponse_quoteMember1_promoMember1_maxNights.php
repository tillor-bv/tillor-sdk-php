<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1
*/
class QuoteGetResponse_quoteMember1_promoMember1_maxNights implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1|null $quoteGetResponse_quoteMember1_promoMember1_maxNightsMember1 Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1
    */
    private ?QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1 $quoteGetResponse_quoteMember1_promoMember1_maxNightsMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse_quoteMember1_promoMember1_maxNights
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse_quoteMember1_promoMember1_maxNights {
        $result = new QuoteGetResponse_quoteMember1_promoMember1_maxNights();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setQuoteGetResponseQuoteMember1PromoMember1MaxNightsMember1(new QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getQuoteGetResponseQuoteMember1PromoMember1MaxNightsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getQuoteGetResponseQuoteMember1PromoMember1MaxNightsMember1());
        }
        return [];
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        return $this->integer;
    }

    /**
     * Gets the quoteGetResponse_quoteMember1_promoMember1_maxNightsMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1
     * @return QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1|null
    */
    public function getQuoteGetResponseQuoteMember1PromoMember1MaxNightsMember1(): ?QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1 {
        return $this->quoteGetResponse_quoteMember1_promoMember1_maxNightsMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getQuoteGetResponseQuoteMember1PromoMember1MaxNightsMember1());
        }
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

    /**
     * Sets the quoteGetResponse_quoteMember1_promoMember1_maxNightsMember1 property value. Composed type representation for type QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1
     * @param QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1|null $value Value to set for the quoteGetResponse_quoteMember1_promoMember1_maxNightsMember1 property.
    */
    public function setQuoteGetResponseQuoteMember1PromoMember1MaxNightsMember1(?QuoteGetResponse_quoteMember1_promoMember1_maxNightsMember1 $value): void {
        $this->quoteGetResponse_quoteMember1_promoMember1_maxNightsMember1 = $value;
    }

}
