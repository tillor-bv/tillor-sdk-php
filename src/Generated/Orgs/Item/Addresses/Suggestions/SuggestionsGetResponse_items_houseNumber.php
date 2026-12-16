<?php

namespace Tillor\Generated\Orgs\Item\Addresses\Suggestions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, SuggestionsGetResponse_items_houseNumberMember1
*/
class SuggestionsGetResponse_items_houseNumber implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var SuggestionsGetResponse_items_houseNumberMember1|null $suggestionsGetResponse_items_houseNumberMember1 Composed type representation for type SuggestionsGetResponse_items_houseNumberMember1
    */
    private ?SuggestionsGetResponse_items_houseNumberMember1 $suggestionsGetResponse_items_houseNumberMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SuggestionsGetResponse_items_houseNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SuggestionsGetResponse_items_houseNumber {
        $result = new SuggestionsGetResponse_items_houseNumber();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setSuggestionsGetResponseItemsHouseNumberMember1(new SuggestionsGetResponse_items_houseNumberMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSuggestionsGetResponseItemsHouseNumberMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSuggestionsGetResponseItemsHouseNumberMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Gets the suggestionsGetResponse_items_houseNumberMember1 property value. Composed type representation for type SuggestionsGetResponse_items_houseNumberMember1
     * @return SuggestionsGetResponse_items_houseNumberMember1|null
    */
    public function getSuggestionsGetResponseItemsHouseNumberMember1(): ?SuggestionsGetResponse_items_houseNumberMember1 {
        return $this->suggestionsGetResponse_items_houseNumberMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getSuggestionsGetResponseItemsHouseNumberMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the suggestionsGetResponse_items_houseNumberMember1 property value. Composed type representation for type SuggestionsGetResponse_items_houseNumberMember1
     * @param SuggestionsGetResponse_items_houseNumberMember1|null $value Value to set for the suggestionsGetResponse_items_houseNumberMember1 property.
    */
    public function setSuggestionsGetResponseItemsHouseNumberMember1(?SuggestionsGetResponse_items_houseNumberMember1 $value): void {
        $this->suggestionsGetResponse_items_houseNumberMember1 = $value;
    }

}
