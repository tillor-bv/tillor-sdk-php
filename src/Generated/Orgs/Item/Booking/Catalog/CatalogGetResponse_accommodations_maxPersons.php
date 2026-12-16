<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CatalogGetResponse_accommodations_maxPersonsMember1, int
*/
class CatalogGetResponse_accommodations_maxPersons implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CatalogGetResponse_accommodations_maxPersonsMember1|null $catalogGetResponse_accommodations_maxPersonsMember1 Composed type representation for type CatalogGetResponse_accommodations_maxPersonsMember1
    */
    private ?CatalogGetResponse_accommodations_maxPersonsMember1 $catalogGetResponse_accommodations_maxPersonsMember1 = null;
    
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_accommodations_maxPersons
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_accommodations_maxPersons {
        $result = new CatalogGetResponse_accommodations_maxPersons();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setCatalogGetResponseAccommodationsMaxPersonsMember1(new CatalogGetResponse_accommodations_maxPersonsMember1());
        }
        return $result;
    }

    /**
     * Gets the catalogGetResponse_accommodations_maxPersonsMember1 property value. Composed type representation for type CatalogGetResponse_accommodations_maxPersonsMember1
     * @return CatalogGetResponse_accommodations_maxPersonsMember1|null
    */
    public function getCatalogGetResponseAccommodationsMaxPersonsMember1(): ?CatalogGetResponse_accommodations_maxPersonsMember1 {
        return $this->catalogGetResponse_accommodations_maxPersonsMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCatalogGetResponseAccommodationsMaxPersonsMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCatalogGetResponseAccommodationsMaxPersonsMember1());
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
            $writer->writeObjectValue(null, $this->getCatalogGetResponseAccommodationsMaxPersonsMember1());
        }
    }

    /**
     * Sets the catalogGetResponse_accommodations_maxPersonsMember1 property value. Composed type representation for type CatalogGetResponse_accommodations_maxPersonsMember1
     * @param CatalogGetResponse_accommodations_maxPersonsMember1|null $value Value to set for the catalogGetResponse_accommodations_maxPersonsMember1 property.
    */
    public function setCatalogGetResponseAccommodationsMaxPersonsMember1(?CatalogGetResponse_accommodations_maxPersonsMember1 $value): void {
        $this->catalogGetResponse_accommodations_maxPersonsMember1 = $value;
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

}
