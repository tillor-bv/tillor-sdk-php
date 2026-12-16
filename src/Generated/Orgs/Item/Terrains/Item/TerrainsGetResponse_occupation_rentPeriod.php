<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes TerrainsGetResponse_occupation_rentPeriodMember1, TerrainsGetResponse_occupation_rentPeriodMember2
*/
class TerrainsGetResponse_occupation_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var TerrainsGetResponse_occupation_rentPeriodMember1|null $terrainsGetResponse_occupation_rentPeriodMember1 Composed type representation for type TerrainsGetResponse_occupation_rentPeriodMember1
    */
    private ?TerrainsGetResponse_occupation_rentPeriodMember1 $terrainsGetResponse_occupation_rentPeriodMember1 = null;
    
    /**
     * @var TerrainsGetResponse_occupation_rentPeriodMember2|null $terrainsGetResponse_occupation_rentPeriodMember2 Composed type representation for type TerrainsGetResponse_occupation_rentPeriodMember2
    */
    private ?TerrainsGetResponse_occupation_rentPeriodMember2 $terrainsGetResponse_occupation_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsGetResponse_occupation_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsGetResponse_occupation_rentPeriod {
        $result = new TerrainsGetResponse_occupation_rentPeriod();
        $result->setTerrainsGetResponseOccupationRentPeriodMember1(new TerrainsGetResponse_occupation_rentPeriodMember1());
        $result->setTerrainsGetResponseOccupationRentPeriodMember2(new TerrainsGetResponse_occupation_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTerrainsGetResponseOccupationRentPeriodMember1() !== null || $this->getTerrainsGetResponseOccupationRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTerrainsGetResponseOccupationRentPeriodMember1(), $this->getTerrainsGetResponseOccupationRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the TerrainsGetResponse_occupation_rentPeriodMember1 property value. Composed type representation for type TerrainsGetResponse_occupation_rentPeriodMember1
     * @return TerrainsGetResponse_occupation_rentPeriodMember1|null
    */
    public function getTerrainsGetResponseOccupationRentPeriodMember1(): ?TerrainsGetResponse_occupation_rentPeriodMember1 {
        return $this->terrainsGetResponse_occupation_rentPeriodMember1;
    }

    /**
     * Gets the TerrainsGetResponse_occupation_rentPeriodMember2 property value. Composed type representation for type TerrainsGetResponse_occupation_rentPeriodMember2
     * @return TerrainsGetResponse_occupation_rentPeriodMember2|null
    */
    public function getTerrainsGetResponseOccupationRentPeriodMember2(): ?TerrainsGetResponse_occupation_rentPeriodMember2 {
        return $this->terrainsGetResponse_occupation_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getTerrainsGetResponseOccupationRentPeriodMember1(), $this->getTerrainsGetResponseOccupationRentPeriodMember2());
    }

    /**
     * Sets the TerrainsGetResponse_occupation_rentPeriodMember1 property value. Composed type representation for type TerrainsGetResponse_occupation_rentPeriodMember1
     * @param TerrainsGetResponse_occupation_rentPeriodMember1|null $value Value to set for the TerrainsGetResponse_occupation_rentPeriodMember1 property.
    */
    public function setTerrainsGetResponseOccupationRentPeriodMember1(?TerrainsGetResponse_occupation_rentPeriodMember1 $value): void {
        $this->terrainsGetResponse_occupation_rentPeriodMember1 = $value;
    }

    /**
     * Sets the TerrainsGetResponse_occupation_rentPeriodMember2 property value. Composed type representation for type TerrainsGetResponse_occupation_rentPeriodMember2
     * @param TerrainsGetResponse_occupation_rentPeriodMember2|null $value Value to set for the TerrainsGetResponse_occupation_rentPeriodMember2 property.
    */
    public function setTerrainsGetResponseOccupationRentPeriodMember2(?TerrainsGetResponse_occupation_rentPeriodMember2 $value): void {
        $this->terrainsGetResponse_occupation_rentPeriodMember2 = $value;
    }

}
