<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Occupation_rentPeriodMember1, Occupation_rentPeriodMember2
*/
class Occupation_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Occupation_rentPeriodMember1|null $occupation_rentPeriodMember1 Composed type representation for type Occupation_rentPeriodMember1
    */
    private ?Occupation_rentPeriodMember1 $occupation_rentPeriodMember1 = null;
    
    /**
     * @var Occupation_rentPeriodMember2|null $occupation_rentPeriodMember2 Composed type representation for type Occupation_rentPeriodMember2
    */
    private ?Occupation_rentPeriodMember2 $occupation_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Occupation_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Occupation_rentPeriod {
        $result = new Occupation_rentPeriod();
        $result->setOccupationRentPeriodMember1(new Occupation_rentPeriodMember1());
        $result->setOccupationRentPeriodMember2(new Occupation_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationRentPeriodMember1() !== null || $this->getOccupationRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationRentPeriodMember1(), $this->getOccupationRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the Occupation_rentPeriodMember1 property value. Composed type representation for type Occupation_rentPeriodMember1
     * @return Occupation_rentPeriodMember1|null
    */
    public function getOccupationRentPeriodMember1(): ?Occupation_rentPeriodMember1 {
        return $this->occupation_rentPeriodMember1;
    }

    /**
     * Gets the Occupation_rentPeriodMember2 property value. Composed type representation for type Occupation_rentPeriodMember2
     * @return Occupation_rentPeriodMember2|null
    */
    public function getOccupationRentPeriodMember2(): ?Occupation_rentPeriodMember2 {
        return $this->occupation_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationRentPeriodMember1(), $this->getOccupationRentPeriodMember2());
    }

    /**
     * Sets the Occupation_rentPeriodMember1 property value. Composed type representation for type Occupation_rentPeriodMember1
     * @param Occupation_rentPeriodMember1|null $value Value to set for the Occupation_rentPeriodMember1 property.
    */
    public function setOccupationRentPeriodMember1(?Occupation_rentPeriodMember1 $value): void {
        $this->occupation_rentPeriodMember1 = $value;
    }

    /**
     * Sets the Occupation_rentPeriodMember2 property value. Composed type representation for type Occupation_rentPeriodMember2
     * @param Occupation_rentPeriodMember2|null $value Value to set for the Occupation_rentPeriodMember2 property.
    */
    public function setOccupationRentPeriodMember2(?Occupation_rentPeriodMember2 $value): void {
        $this->occupation_rentPeriodMember2 = $value;
    }

}
