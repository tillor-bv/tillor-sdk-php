<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MetersGetResponse_items_occupation_rentPeriodMember1, MetersGetResponse_items_occupation_rentPeriodMember2
*/
class MetersGetResponse_items_occupation_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MetersGetResponse_items_occupation_rentPeriodMember1|null $metersGetResponse_items_occupation_rentPeriodMember1 Composed type representation for type MetersGetResponse_items_occupation_rentPeriodMember1
    */
    private ?MetersGetResponse_items_occupation_rentPeriodMember1 $metersGetResponse_items_occupation_rentPeriodMember1 = null;
    
    /**
     * @var MetersGetResponse_items_occupation_rentPeriodMember2|null $metersGetResponse_items_occupation_rentPeriodMember2 Composed type representation for type MetersGetResponse_items_occupation_rentPeriodMember2
    */
    private ?MetersGetResponse_items_occupation_rentPeriodMember2 $metersGetResponse_items_occupation_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersGetResponse_items_occupation_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersGetResponse_items_occupation_rentPeriod {
        $result = new MetersGetResponse_items_occupation_rentPeriod();
        $result->setMetersGetResponseItemsOccupationRentPeriodMember1(new MetersGetResponse_items_occupation_rentPeriodMember1());
        $result->setMetersGetResponseItemsOccupationRentPeriodMember2(new MetersGetResponse_items_occupation_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMetersGetResponseItemsOccupationRentPeriodMember1() !== null || $this->getMetersGetResponseItemsOccupationRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMetersGetResponseItemsOccupationRentPeriodMember1(), $this->getMetersGetResponseItemsOccupationRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the metersGetResponse_items_occupation_rentPeriodMember1 property value. Composed type representation for type MetersGetResponse_items_occupation_rentPeriodMember1
     * @return MetersGetResponse_items_occupation_rentPeriodMember1|null
    */
    public function getMetersGetResponseItemsOccupationRentPeriodMember1(): ?MetersGetResponse_items_occupation_rentPeriodMember1 {
        return $this->metersGetResponse_items_occupation_rentPeriodMember1;
    }

    /**
     * Gets the metersGetResponse_items_occupation_rentPeriodMember2 property value. Composed type representation for type MetersGetResponse_items_occupation_rentPeriodMember2
     * @return MetersGetResponse_items_occupation_rentPeriodMember2|null
    */
    public function getMetersGetResponseItemsOccupationRentPeriodMember2(): ?MetersGetResponse_items_occupation_rentPeriodMember2 {
        return $this->metersGetResponse_items_occupation_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMetersGetResponseItemsOccupationRentPeriodMember1(), $this->getMetersGetResponseItemsOccupationRentPeriodMember2());
    }

    /**
     * Sets the metersGetResponse_items_occupation_rentPeriodMember1 property value. Composed type representation for type MetersGetResponse_items_occupation_rentPeriodMember1
     * @param MetersGetResponse_items_occupation_rentPeriodMember1|null $value Value to set for the metersGetResponse_items_occupation_rentPeriodMember1 property.
    */
    public function setMetersGetResponseItemsOccupationRentPeriodMember1(?MetersGetResponse_items_occupation_rentPeriodMember1 $value): void {
        $this->metersGetResponse_items_occupation_rentPeriodMember1 = $value;
    }

    /**
     * Sets the metersGetResponse_items_occupation_rentPeriodMember2 property value. Composed type representation for type MetersGetResponse_items_occupation_rentPeriodMember2
     * @param MetersGetResponse_items_occupation_rentPeriodMember2|null $value Value to set for the metersGetResponse_items_occupation_rentPeriodMember2 property.
    */
    public function setMetersGetResponseItemsOccupationRentPeriodMember2(?MetersGetResponse_items_occupation_rentPeriodMember2 $value): void {
        $this->metersGetResponse_items_occupation_rentPeriodMember2 = $value;
    }

}
