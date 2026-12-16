<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes QuoteGetResponse_accommodationNameMember1, string
*/
class QuoteGetResponse_accommodationName implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var QuoteGetResponse_accommodationNameMember1|null $quoteGetResponse_accommodationNameMember1 Composed type representation for type QuoteGetResponse_accommodationNameMember1
    */
    private ?QuoteGetResponse_accommodationNameMember1 $quoteGetResponse_accommodationNameMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse_accommodationName
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse_accommodationName {
        $result = new QuoteGetResponse_accommodationName();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setQuoteGetResponseAccommodationNameMember1(new QuoteGetResponse_accommodationNameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getQuoteGetResponseAccommodationNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getQuoteGetResponseAccommodationNameMember1());
        }
        return [];
    }

    /**
     * Gets the quoteGetResponse_accommodationNameMember1 property value. Composed type representation for type QuoteGetResponse_accommodationNameMember1
     * @return QuoteGetResponse_accommodationNameMember1|null
    */
    public function getQuoteGetResponseAccommodationNameMember1(): ?QuoteGetResponse_accommodationNameMember1 {
        return $this->quoteGetResponse_accommodationNameMember1;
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
            $writer->writeObjectValue(null, $this->getQuoteGetResponseAccommodationNameMember1());
        }
    }

    /**
     * Sets the quoteGetResponse_accommodationNameMember1 property value. Composed type representation for type QuoteGetResponse_accommodationNameMember1
     * @param QuoteGetResponse_accommodationNameMember1|null $value Value to set for the quoteGetResponse_accommodationNameMember1 property.
    */
    public function setQuoteGetResponseAccommodationNameMember1(?QuoteGetResponse_accommodationNameMember1 $value): void {
        $this->quoteGetResponse_accommodationNameMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
