<?php

namespace Tillor\Generated\Orgs\Item\Booking\Accommodations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccommodationsPutRequestBody_maxNightsMember1, int
*/
class AccommodationsPutRequestBody_maxNights implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccommodationsPutRequestBody_maxNightsMember1|null $accommodationsPutRequestBody_maxNightsMember1 Composed type representation for type AccommodationsPutRequestBody_maxNightsMember1
    */
    private ?AccommodationsPutRequestBody_maxNightsMember1 $accommodationsPutRequestBody_maxNightsMember1 = null;
    
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccommodationsPutRequestBody_maxNights
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccommodationsPutRequestBody_maxNights {
        $result = new AccommodationsPutRequestBody_maxNights();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setAccommodationsPutRequestBodyMaxNightsMember1(new AccommodationsPutRequestBody_maxNightsMember1());
        }
        return $result;
    }

    /**
     * Gets the AccommodationsPutRequestBody_maxNightsMember1 property value. Composed type representation for type AccommodationsPutRequestBody_maxNightsMember1
     * @return AccommodationsPutRequestBody_maxNightsMember1|null
    */
    public function getAccommodationsPutRequestBodyMaxNightsMember1(): ?AccommodationsPutRequestBody_maxNightsMember1 {
        return $this->accommodationsPutRequestBody_maxNightsMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAccommodationsPutRequestBodyMaxNightsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccommodationsPutRequestBodyMaxNightsMember1());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getAccommodationsPutRequestBodyMaxNightsMember1());
        }
    }

    /**
     * Sets the AccommodationsPutRequestBody_maxNightsMember1 property value. Composed type representation for type AccommodationsPutRequestBody_maxNightsMember1
     * @param AccommodationsPutRequestBody_maxNightsMember1|null $value Value to set for the AccommodationsPutRequestBody_maxNightsMember1 property.
    */
    public function setAccommodationsPutRequestBodyMaxNightsMember1(?AccommodationsPutRequestBody_maxNightsMember1 $value): void {
        $this->accommodationsPutRequestBody_maxNightsMember1 = $value;
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

}
