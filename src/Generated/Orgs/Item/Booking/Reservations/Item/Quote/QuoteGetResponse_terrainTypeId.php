<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\Quote;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes QuoteGetResponse_terrainTypeIdMember1, string
*/
class QuoteGetResponse_terrainTypeId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var QuoteGetResponse_terrainTypeIdMember1|null $quoteGetResponse_terrainTypeIdMember1 Composed type representation for type QuoteGetResponse_terrainTypeIdMember1
    */
    private ?QuoteGetResponse_terrainTypeIdMember1 $quoteGetResponse_terrainTypeIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteGetResponse_terrainTypeId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteGetResponse_terrainTypeId {
        $result = new QuoteGetResponse_terrainTypeId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setQuoteGetResponseTerrainTypeIdMember1(new QuoteGetResponse_terrainTypeIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getQuoteGetResponseTerrainTypeIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getQuoteGetResponseTerrainTypeIdMember1());
        }
        return [];
    }

    /**
     * Gets the quoteGetResponse_terrainTypeIdMember1 property value. Composed type representation for type QuoteGetResponse_terrainTypeIdMember1
     * @return QuoteGetResponse_terrainTypeIdMember1|null
    */
    public function getQuoteGetResponseTerrainTypeIdMember1(): ?QuoteGetResponse_terrainTypeIdMember1 {
        return $this->quoteGetResponse_terrainTypeIdMember1;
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
            $writer->writeObjectValue(null, $this->getQuoteGetResponseTerrainTypeIdMember1());
        }
    }

    /**
     * Sets the quoteGetResponse_terrainTypeIdMember1 property value. Composed type representation for type QuoteGetResponse_terrainTypeIdMember1
     * @param QuoteGetResponse_terrainTypeIdMember1|null $value Value to set for the quoteGetResponse_terrainTypeIdMember1 property.
    */
    public function setQuoteGetResponseTerrainTypeIdMember1(?QuoteGetResponse_terrainTypeIdMember1 $value): void {
        $this->quoteGetResponse_terrainTypeIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
