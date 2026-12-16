<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes WithMeterGetResponse_occupation_rentPeriodMember1, WithMeterGetResponse_occupation_rentPeriodMember2
*/
class WithMeterGetResponse_occupation_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var WithMeterGetResponse_occupation_rentPeriodMember1|null $withMeterGetResponse_occupation_rentPeriodMember1 Composed type representation for type WithMeterGetResponse_occupation_rentPeriodMember1
    */
    private ?WithMeterGetResponse_occupation_rentPeriodMember1 $withMeterGetResponse_occupation_rentPeriodMember1 = null;
    
    /**
     * @var WithMeterGetResponse_occupation_rentPeriodMember2|null $withMeterGetResponse_occupation_rentPeriodMember2 Composed type representation for type WithMeterGetResponse_occupation_rentPeriodMember2
    */
    private ?WithMeterGetResponse_occupation_rentPeriodMember2 $withMeterGetResponse_occupation_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithMeterGetResponse_occupation_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithMeterGetResponse_occupation_rentPeriod {
        $result = new WithMeterGetResponse_occupation_rentPeriod();
        $result->setWithMeterGetResponseOccupationRentPeriodMember1(new WithMeterGetResponse_occupation_rentPeriodMember1());
        $result->setWithMeterGetResponseOccupationRentPeriodMember2(new WithMeterGetResponse_occupation_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithMeterGetResponseOccupationRentPeriodMember1() !== null || $this->getWithMeterGetResponseOccupationRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithMeterGetResponseOccupationRentPeriodMember1(), $this->getWithMeterGetResponseOccupationRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the WithMeterGetResponse_occupation_rentPeriodMember1 property value. Composed type representation for type WithMeterGetResponse_occupation_rentPeriodMember1
     * @return WithMeterGetResponse_occupation_rentPeriodMember1|null
    */
    public function getWithMeterGetResponseOccupationRentPeriodMember1(): ?WithMeterGetResponse_occupation_rentPeriodMember1 {
        return $this->withMeterGetResponse_occupation_rentPeriodMember1;
    }

    /**
     * Gets the WithMeterGetResponse_occupation_rentPeriodMember2 property value. Composed type representation for type WithMeterGetResponse_occupation_rentPeriodMember2
     * @return WithMeterGetResponse_occupation_rentPeriodMember2|null
    */
    public function getWithMeterGetResponseOccupationRentPeriodMember2(): ?WithMeterGetResponse_occupation_rentPeriodMember2 {
        return $this->withMeterGetResponse_occupation_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getWithMeterGetResponseOccupationRentPeriodMember1(), $this->getWithMeterGetResponseOccupationRentPeriodMember2());
    }

    /**
     * Sets the WithMeterGetResponse_occupation_rentPeriodMember1 property value. Composed type representation for type WithMeterGetResponse_occupation_rentPeriodMember1
     * @param WithMeterGetResponse_occupation_rentPeriodMember1|null $value Value to set for the WithMeterGetResponse_occupation_rentPeriodMember1 property.
    */
    public function setWithMeterGetResponseOccupationRentPeriodMember1(?WithMeterGetResponse_occupation_rentPeriodMember1 $value): void {
        $this->withMeterGetResponse_occupation_rentPeriodMember1 = $value;
    }

    /**
     * Sets the WithMeterGetResponse_occupation_rentPeriodMember2 property value. Composed type representation for type WithMeterGetResponse_occupation_rentPeriodMember2
     * @param WithMeterGetResponse_occupation_rentPeriodMember2|null $value Value to set for the WithMeterGetResponse_occupation_rentPeriodMember2 property.
    */
    public function setWithMeterGetResponseOccupationRentPeriodMember2(?WithMeterGetResponse_occupation_rentPeriodMember2 $value): void {
        $this->withMeterGetResponse_occupation_rentPeriodMember2 = $value;
    }

}
