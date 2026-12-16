<?php

namespace Tillor\Generated\Orgs\Item\Addresses\Suggestions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, SuggestionsGetResponse_items_cityMember1
*/
class SuggestionsGetResponse_items_city implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var SuggestionsGetResponse_items_cityMember1|null $suggestionsGetResponse_items_cityMember1 Composed type representation for type SuggestionsGetResponse_items_cityMember1
    */
    private ?SuggestionsGetResponse_items_cityMember1 $suggestionsGetResponse_items_cityMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SuggestionsGetResponse_items_city
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SuggestionsGetResponse_items_city {
        $result = new SuggestionsGetResponse_items_city();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setSuggestionsGetResponseItemsCityMember1(new SuggestionsGetResponse_items_cityMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSuggestionsGetResponseItemsCityMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSuggestionsGetResponseItemsCityMember1());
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
     * Gets the suggestionsGetResponse_items_cityMember1 property value. Composed type representation for type SuggestionsGetResponse_items_cityMember1
     * @return SuggestionsGetResponse_items_cityMember1|null
    */
    public function getSuggestionsGetResponseItemsCityMember1(): ?SuggestionsGetResponse_items_cityMember1 {
        return $this->suggestionsGetResponse_items_cityMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getSuggestionsGetResponseItemsCityMember1());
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
     * Sets the suggestionsGetResponse_items_cityMember1 property value. Composed type representation for type SuggestionsGetResponse_items_cityMember1
     * @param SuggestionsGetResponse_items_cityMember1|null $value Value to set for the suggestionsGetResponse_items_cityMember1 property.
    */
    public function setSuggestionsGetResponseItemsCityMember1(?SuggestionsGetResponse_items_cityMember1 $value): void {
        $this->suggestionsGetResponse_items_cityMember1 = $value;
    }

}
