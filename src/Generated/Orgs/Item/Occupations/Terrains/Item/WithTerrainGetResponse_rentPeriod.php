<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes WithTerrainGetResponse_rentPeriodMember1, WithTerrainGetResponse_rentPeriodMember2
*/
class WithTerrainGetResponse_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var WithTerrainGetResponse_rentPeriodMember1|null $withTerrainGetResponse_rentPeriodMember1 Composed type representation for type WithTerrainGetResponse_rentPeriodMember1
    */
    private ?WithTerrainGetResponse_rentPeriodMember1 $withTerrainGetResponse_rentPeriodMember1 = null;
    
    /**
     * @var WithTerrainGetResponse_rentPeriodMember2|null $withTerrainGetResponse_rentPeriodMember2 Composed type representation for type WithTerrainGetResponse_rentPeriodMember2
    */
    private ?WithTerrainGetResponse_rentPeriodMember2 $withTerrainGetResponse_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithTerrainGetResponse_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithTerrainGetResponse_rentPeriod {
        $result = new WithTerrainGetResponse_rentPeriod();
        $result->setWithTerrainGetResponseRentPeriodMember1(new WithTerrainGetResponse_rentPeriodMember1());
        $result->setWithTerrainGetResponseRentPeriodMember2(new WithTerrainGetResponse_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithTerrainGetResponseRentPeriodMember1() !== null || $this->getWithTerrainGetResponseRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithTerrainGetResponseRentPeriodMember1(), $this->getWithTerrainGetResponseRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the WithTerrainGetResponse_rentPeriodMember1 property value. Composed type representation for type WithTerrainGetResponse_rentPeriodMember1
     * @return WithTerrainGetResponse_rentPeriodMember1|null
    */
    public function getWithTerrainGetResponseRentPeriodMember1(): ?WithTerrainGetResponse_rentPeriodMember1 {
        return $this->withTerrainGetResponse_rentPeriodMember1;
    }

    /**
     * Gets the WithTerrainGetResponse_rentPeriodMember2 property value. Composed type representation for type WithTerrainGetResponse_rentPeriodMember2
     * @return WithTerrainGetResponse_rentPeriodMember2|null
    */
    public function getWithTerrainGetResponseRentPeriodMember2(): ?WithTerrainGetResponse_rentPeriodMember2 {
        return $this->withTerrainGetResponse_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getWithTerrainGetResponseRentPeriodMember1(), $this->getWithTerrainGetResponseRentPeriodMember2());
    }

    /**
     * Sets the WithTerrainGetResponse_rentPeriodMember1 property value. Composed type representation for type WithTerrainGetResponse_rentPeriodMember1
     * @param WithTerrainGetResponse_rentPeriodMember1|null $value Value to set for the WithTerrainGetResponse_rentPeriodMember1 property.
    */
    public function setWithTerrainGetResponseRentPeriodMember1(?WithTerrainGetResponse_rentPeriodMember1 $value): void {
        $this->withTerrainGetResponse_rentPeriodMember1 = $value;
    }

    /**
     * Sets the WithTerrainGetResponse_rentPeriodMember2 property value. Composed type representation for type WithTerrainGetResponse_rentPeriodMember2
     * @param WithTerrainGetResponse_rentPeriodMember2|null $value Value to set for the WithTerrainGetResponse_rentPeriodMember2 property.
    */
    public function setWithTerrainGetResponseRentPeriodMember2(?WithTerrainGetResponse_rentPeriodMember2 $value): void {
        $this->withTerrainGetResponse_rentPeriodMember2 = $value;
    }

}
