<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsGetResponse_rentPeriodMember1, OccupationsGetResponse_rentPeriodMember2
*/
class OccupationsGetResponse_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OccupationsGetResponse_rentPeriodMember1|null $occupationsGetResponse_rentPeriodMember1 Composed type representation for type OccupationsGetResponse_rentPeriodMember1
    */
    private ?OccupationsGetResponse_rentPeriodMember1 $occupationsGetResponse_rentPeriodMember1 = null;
    
    /**
     * @var OccupationsGetResponse_rentPeriodMember2|null $occupationsGetResponse_rentPeriodMember2 Composed type representation for type OccupationsGetResponse_rentPeriodMember2
    */
    private ?OccupationsGetResponse_rentPeriodMember2 $occupationsGetResponse_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_rentPeriod {
        $result = new OccupationsGetResponse_rentPeriod();
        $result->setOccupationsGetResponseRentPeriodMember1(new OccupationsGetResponse_rentPeriodMember1());
        $result->setOccupationsGetResponseRentPeriodMember2(new OccupationsGetResponse_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsGetResponseRentPeriodMember1() !== null || $this->getOccupationsGetResponseRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsGetResponseRentPeriodMember1(), $this->getOccupationsGetResponseRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the OccupationsGetResponse_rentPeriodMember1 property value. Composed type representation for type OccupationsGetResponse_rentPeriodMember1
     * @return OccupationsGetResponse_rentPeriodMember1|null
    */
    public function getOccupationsGetResponseRentPeriodMember1(): ?OccupationsGetResponse_rentPeriodMember1 {
        return $this->occupationsGetResponse_rentPeriodMember1;
    }

    /**
     * Gets the OccupationsGetResponse_rentPeriodMember2 property value. Composed type representation for type OccupationsGetResponse_rentPeriodMember2
     * @return OccupationsGetResponse_rentPeriodMember2|null
    */
    public function getOccupationsGetResponseRentPeriodMember2(): ?OccupationsGetResponse_rentPeriodMember2 {
        return $this->occupationsGetResponse_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsGetResponseRentPeriodMember1(), $this->getOccupationsGetResponseRentPeriodMember2());
    }

    /**
     * Sets the OccupationsGetResponse_rentPeriodMember1 property value. Composed type representation for type OccupationsGetResponse_rentPeriodMember1
     * @param OccupationsGetResponse_rentPeriodMember1|null $value Value to set for the OccupationsGetResponse_rentPeriodMember1 property.
    */
    public function setOccupationsGetResponseRentPeriodMember1(?OccupationsGetResponse_rentPeriodMember1 $value): void {
        $this->occupationsGetResponse_rentPeriodMember1 = $value;
    }

    /**
     * Sets the OccupationsGetResponse_rentPeriodMember2 property value. Composed type representation for type OccupationsGetResponse_rentPeriodMember2
     * @param OccupationsGetResponse_rentPeriodMember2|null $value Value to set for the OccupationsGetResponse_rentPeriodMember2 property.
    */
    public function setOccupationsGetResponseRentPeriodMember2(?OccupationsGetResponse_rentPeriodMember2 $value): void {
        $this->occupationsGetResponse_rentPeriodMember2 = $value;
    }

}
