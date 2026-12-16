<?php

namespace Tillor\Generated\Orgs\Item\Booking\Accommodations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccommodationsPutRequestBody_maxPersonsMember1, int
*/
class AccommodationsPutRequestBody_maxPersons implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccommodationsPutRequestBody_maxPersonsMember1|null $accommodationsPutRequestBody_maxPersonsMember1 Composed type representation for type AccommodationsPutRequestBody_maxPersonsMember1
    */
    private ?AccommodationsPutRequestBody_maxPersonsMember1 $accommodationsPutRequestBody_maxPersonsMember1 = null;
    
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccommodationsPutRequestBody_maxPersons
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccommodationsPutRequestBody_maxPersons {
        $result = new AccommodationsPutRequestBody_maxPersons();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setAccommodationsPutRequestBodyMaxPersonsMember1(new AccommodationsPutRequestBody_maxPersonsMember1());
        }
        return $result;
    }

    /**
     * Gets the AccommodationsPutRequestBody_maxPersonsMember1 property value. Composed type representation for type AccommodationsPutRequestBody_maxPersonsMember1
     * @return AccommodationsPutRequestBody_maxPersonsMember1|null
    */
    public function getAccommodationsPutRequestBodyMaxPersonsMember1(): ?AccommodationsPutRequestBody_maxPersonsMember1 {
        return $this->accommodationsPutRequestBody_maxPersonsMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAccommodationsPutRequestBodyMaxPersonsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccommodationsPutRequestBodyMaxPersonsMember1());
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
            $writer->writeObjectValue(null, $this->getAccommodationsPutRequestBodyMaxPersonsMember1());
        }
    }

    /**
     * Sets the AccommodationsPutRequestBody_maxPersonsMember1 property value. Composed type representation for type AccommodationsPutRequestBody_maxPersonsMember1
     * @param AccommodationsPutRequestBody_maxPersonsMember1|null $value Value to set for the AccommodationsPutRequestBody_maxPersonsMember1 property.
    */
    public function setAccommodationsPutRequestBodyMaxPersonsMember1(?AccommodationsPutRequestBody_maxPersonsMember1 $value): void {
        $this->accommodationsPutRequestBody_maxPersonsMember1 = $value;
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

}
