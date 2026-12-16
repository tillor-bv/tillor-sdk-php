<?php

namespace Tillor\Generated\Orgs\Item\Booking\Accommodations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccommodationsPutRequestBody_basePricePerNightMember1, float
*/
class AccommodationsPutRequestBody_basePricePerNight implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccommodationsPutRequestBody_basePricePerNightMember1|null $accommodationsPutRequestBody_basePricePerNightMember1 Composed type representation for type AccommodationsPutRequestBody_basePricePerNightMember1
    */
    private ?AccommodationsPutRequestBody_basePricePerNightMember1 $accommodationsPutRequestBody_basePricePerNightMember1 = null;
    
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccommodationsPutRequestBody_basePricePerNight
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccommodationsPutRequestBody_basePricePerNight {
        $result = new AccommodationsPutRequestBody_basePricePerNight();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setAccommodationsPutRequestBodyBasePricePerNightMember1(new AccommodationsPutRequestBody_basePricePerNightMember1());
        }
        return $result;
    }

    /**
     * Gets the AccommodationsPutRequestBody_basePricePerNightMember1 property value. Composed type representation for type AccommodationsPutRequestBody_basePricePerNightMember1
     * @return AccommodationsPutRequestBody_basePricePerNightMember1|null
    */
    public function getAccommodationsPutRequestBodyBasePricePerNightMember1(): ?AccommodationsPutRequestBody_basePricePerNightMember1 {
        return $this->accommodationsPutRequestBody_basePricePerNightMember1;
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
        if ($this->getAccommodationsPutRequestBodyBasePricePerNightMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccommodationsPutRequestBodyBasePricePerNightMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDouble() !== null) {
            $writer->writeFloatValue(null, $this->getDouble());
        } else {
            $writer->writeObjectValue(null, $this->getAccommodationsPutRequestBodyBasePricePerNightMember1());
        }
    }

    /**
     * Sets the AccommodationsPutRequestBody_basePricePerNightMember1 property value. Composed type representation for type AccommodationsPutRequestBody_basePricePerNightMember1
     * @param AccommodationsPutRequestBody_basePricePerNightMember1|null $value Value to set for the AccommodationsPutRequestBody_basePricePerNightMember1 property.
    */
    public function setAccommodationsPutRequestBodyBasePricePerNightMember1(?AccommodationsPutRequestBody_basePricePerNightMember1 $value): void {
        $this->accommodationsPutRequestBody_basePricePerNightMember1 = $value;
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

}
