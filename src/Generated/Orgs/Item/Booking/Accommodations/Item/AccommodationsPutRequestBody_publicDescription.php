<?php

namespace Tillor\Generated\Orgs\Item\Booking\Accommodations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccommodationsPutRequestBody_publicDescriptionMember1, string
*/
class AccommodationsPutRequestBody_publicDescription implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccommodationsPutRequestBody_publicDescriptionMember1|null $accommodationsPutRequestBody_publicDescriptionMember1 Composed type representation for type AccommodationsPutRequestBody_publicDescriptionMember1
    */
    private ?AccommodationsPutRequestBody_publicDescriptionMember1 $accommodationsPutRequestBody_publicDescriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccommodationsPutRequestBody_publicDescription
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccommodationsPutRequestBody_publicDescription {
        $result = new AccommodationsPutRequestBody_publicDescription();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setAccommodationsPutRequestBodyPublicDescriptionMember1(new AccommodationsPutRequestBody_publicDescriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the AccommodationsPutRequestBody_publicDescriptionMember1 property value. Composed type representation for type AccommodationsPutRequestBody_publicDescriptionMember1
     * @return AccommodationsPutRequestBody_publicDescriptionMember1|null
    */
    public function getAccommodationsPutRequestBodyPublicDescriptionMember1(): ?AccommodationsPutRequestBody_publicDescriptionMember1 {
        return $this->accommodationsPutRequestBody_publicDescriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAccommodationsPutRequestBodyPublicDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccommodationsPutRequestBodyPublicDescriptionMember1());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getAccommodationsPutRequestBodyPublicDescriptionMember1());
        }
    }

    /**
     * Sets the AccommodationsPutRequestBody_publicDescriptionMember1 property value. Composed type representation for type AccommodationsPutRequestBody_publicDescriptionMember1
     * @param AccommodationsPutRequestBody_publicDescriptionMember1|null $value Value to set for the AccommodationsPutRequestBody_publicDescriptionMember1 property.
    */
    public function setAccommodationsPutRequestBodyPublicDescriptionMember1(?AccommodationsPutRequestBody_publicDescriptionMember1 $value): void {
        $this->accommodationsPutRequestBody_publicDescriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
