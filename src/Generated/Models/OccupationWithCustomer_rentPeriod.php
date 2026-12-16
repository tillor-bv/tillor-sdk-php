<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationWithCustomer_rentPeriodMember1, OccupationWithCustomer_rentPeriodMember2
*/
class OccupationWithCustomer_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OccupationWithCustomer_rentPeriodMember1|null $occupationWithCustomer_rentPeriodMember1 Composed type representation for type OccupationWithCustomer_rentPeriodMember1
    */
    private ?OccupationWithCustomer_rentPeriodMember1 $occupationWithCustomer_rentPeriodMember1 = null;
    
    /**
     * @var OccupationWithCustomer_rentPeriodMember2|null $occupationWithCustomer_rentPeriodMember2 Composed type representation for type OccupationWithCustomer_rentPeriodMember2
    */
    private ?OccupationWithCustomer_rentPeriodMember2 $occupationWithCustomer_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationWithCustomer_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationWithCustomer_rentPeriod {
        $result = new OccupationWithCustomer_rentPeriod();
        $result->setOccupationWithCustomerRentPeriodMember1(new OccupationWithCustomer_rentPeriodMember1());
        $result->setOccupationWithCustomerRentPeriodMember2(new OccupationWithCustomer_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationWithCustomerRentPeriodMember1() !== null || $this->getOccupationWithCustomerRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationWithCustomerRentPeriodMember1(), $this->getOccupationWithCustomerRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the OccupationWithCustomer_rentPeriodMember1 property value. Composed type representation for type OccupationWithCustomer_rentPeriodMember1
     * @return OccupationWithCustomer_rentPeriodMember1|null
    */
    public function getOccupationWithCustomerRentPeriodMember1(): ?OccupationWithCustomer_rentPeriodMember1 {
        return $this->occupationWithCustomer_rentPeriodMember1;
    }

    /**
     * Gets the OccupationWithCustomer_rentPeriodMember2 property value. Composed type representation for type OccupationWithCustomer_rentPeriodMember2
     * @return OccupationWithCustomer_rentPeriodMember2|null
    */
    public function getOccupationWithCustomerRentPeriodMember2(): ?OccupationWithCustomer_rentPeriodMember2 {
        return $this->occupationWithCustomer_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationWithCustomerRentPeriodMember1(), $this->getOccupationWithCustomerRentPeriodMember2());
    }

    /**
     * Sets the OccupationWithCustomer_rentPeriodMember1 property value. Composed type representation for type OccupationWithCustomer_rentPeriodMember1
     * @param OccupationWithCustomer_rentPeriodMember1|null $value Value to set for the OccupationWithCustomer_rentPeriodMember1 property.
    */
    public function setOccupationWithCustomerRentPeriodMember1(?OccupationWithCustomer_rentPeriodMember1 $value): void {
        $this->occupationWithCustomer_rentPeriodMember1 = $value;
    }

    /**
     * Sets the OccupationWithCustomer_rentPeriodMember2 property value. Composed type representation for type OccupationWithCustomer_rentPeriodMember2
     * @param OccupationWithCustomer_rentPeriodMember2|null $value Value to set for the OccupationWithCustomer_rentPeriodMember2 property.
    */
    public function setOccupationWithCustomerRentPeriodMember2(?OccupationWithCustomer_rentPeriodMember2 $value): void {
        $this->occupationWithCustomer_rentPeriodMember2 = $value;
    }

}
