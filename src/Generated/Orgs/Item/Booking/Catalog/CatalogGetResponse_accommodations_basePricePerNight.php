<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CatalogGetResponse_accommodations_basePricePerNightMember1, float
*/
class CatalogGetResponse_accommodations_basePricePerNight implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CatalogGetResponse_accommodations_basePricePerNightMember1|null $catalogGetResponse_accommodations_basePricePerNightMember1 Composed type representation for type CatalogGetResponse_accommodations_basePricePerNightMember1
    */
    private ?CatalogGetResponse_accommodations_basePricePerNightMember1 $catalogGetResponse_accommodations_basePricePerNightMember1 = null;
    
    /**
     * @var float|null $double Composed type representation for type float
    */
    private ?float $double = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_accommodations_basePricePerNight
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_accommodations_basePricePerNight {
        $result = new CatalogGetResponse_accommodations_basePricePerNight();
        if ($parseNode->getFloatValue() !== null) {
            $result->setDouble($parseNode->getFloatValue());
        } else {
            $result->setCatalogGetResponseAccommodationsBasePricePerNightMember1(new CatalogGetResponse_accommodations_basePricePerNightMember1());
        }
        return $result;
    }

    /**
     * Gets the catalogGetResponse_accommodations_basePricePerNightMember1 property value. Composed type representation for type CatalogGetResponse_accommodations_basePricePerNightMember1
     * @return CatalogGetResponse_accommodations_basePricePerNightMember1|null
    */
    public function getCatalogGetResponseAccommodationsBasePricePerNightMember1(): ?CatalogGetResponse_accommodations_basePricePerNightMember1 {
        return $this->catalogGetResponse_accommodations_basePricePerNightMember1;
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
        if ($this->getCatalogGetResponseAccommodationsBasePricePerNightMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCatalogGetResponseAccommodationsBasePricePerNightMember1());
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
            $writer->writeObjectValue(null, $this->getCatalogGetResponseAccommodationsBasePricePerNightMember1());
        }
    }

    /**
     * Sets the catalogGetResponse_accommodations_basePricePerNightMember1 property value. Composed type representation for type CatalogGetResponse_accommodations_basePricePerNightMember1
     * @param CatalogGetResponse_accommodations_basePricePerNightMember1|null $value Value to set for the catalogGetResponse_accommodations_basePricePerNightMember1 property.
    */
    public function setCatalogGetResponseAccommodationsBasePricePerNightMember1(?CatalogGetResponse_accommodations_basePricePerNightMember1 $value): void {
        $this->catalogGetResponse_accommodations_basePricePerNightMember1 = $value;
    }

    /**
     * Sets the double property value. Composed type representation for type float
     * @param float|null $value Value to set for the double property.
    */
    public function setDouble(?float $value): void {
        $this->double = $value;
    }

}
