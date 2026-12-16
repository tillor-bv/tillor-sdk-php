<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_items_rentPeriodMember1, OccupationsGetResponse_items_rentPeriodMember2
*/
class OccupationsGetResponse_items_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OccupationsGetResponse_items_rentPeriodMember1|null $occupationsGetResponse_items_rentPeriodMember1 Composed type representation for type OccupationsGetResponse_items_rentPeriodMember1
    */
    private ?OccupationsGetResponse_items_rentPeriodMember1 $occupationsGetResponse_items_rentPeriodMember1 = null;
    
    /**
     * @var OccupationsGetResponse_items_rentPeriodMember2|null $occupationsGetResponse_items_rentPeriodMember2 Composed type representation for type OccupationsGetResponse_items_rentPeriodMember2
    */
    private ?OccupationsGetResponse_items_rentPeriodMember2 $occupationsGetResponse_items_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_items_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_items_rentPeriod {
        $result = new OccupationsGetResponse_items_rentPeriod();
        $result->setOccupationsGetResponseItemsRentPeriodMember1(new OccupationsGetResponse_items_rentPeriodMember1());
        $result->setOccupationsGetResponseItemsRentPeriodMember2(new OccupationsGetResponse_items_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseItemsRentPeriodMember1() !== null || $this->getOccupationsGetResponseItemsRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseItemsRentPeriodMember1(), $this->getOccupationsGetResponseItemsRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the occupationsGetResponse_items_rentPeriodMember1 property value. Composed type representation for type OccupationsGetResponse_items_rentPeriodMember1
     * @return OccupationsGetResponse_items_rentPeriodMember1|null
    */
    public function getOccupationsGetResponseItemsRentPeriodMember1(): ?OccupationsGetResponse_items_rentPeriodMember1 {
        return $this->occupationsGetResponse_items_rentPeriodMember1;
    }

    /**
     * Gets the occupationsGetResponse_items_rentPeriodMember2 property value. Composed type representation for type OccupationsGetResponse_items_rentPeriodMember2
     * @return OccupationsGetResponse_items_rentPeriodMember2|null
    */
    public function getOccupationsGetResponseItemsRentPeriodMember2(): ?OccupationsGetResponse_items_rentPeriodMember2 {
        return $this->occupationsGetResponse_items_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseItemsRentPeriodMember1(), $this->getOccupationsGetResponseItemsRentPeriodMember2());
    }

    /**
     * Sets the occupationsGetResponse_items_rentPeriodMember1 property value. Composed type representation for type OccupationsGetResponse_items_rentPeriodMember1
     * @param OccupationsGetResponse_items_rentPeriodMember1|null $value Value to set for the occupationsGetResponse_items_rentPeriodMember1 property.
    */
    public function setOccupationsGetResponseItemsRentPeriodMember1(?OccupationsGetResponse_items_rentPeriodMember1 $value): void {
        $this->occupationsGetResponse_items_rentPeriodMember1 = $value;
    }

    /**
     * Sets the occupationsGetResponse_items_rentPeriodMember2 property value. Composed type representation for type OccupationsGetResponse_items_rentPeriodMember2
     * @param OccupationsGetResponse_items_rentPeriodMember2|null $value Value to set for the occupationsGetResponse_items_rentPeriodMember2 property.
    */
    public function setOccupationsGetResponseItemsRentPeriodMember2(?OccupationsGetResponse_items_rentPeriodMember2 $value): void {
        $this->occupationsGetResponse_items_rentPeriodMember2 = $value;
    }

}
