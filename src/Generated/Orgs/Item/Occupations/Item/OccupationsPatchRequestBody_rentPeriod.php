<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OccupationsPatchRequestBody_rentPeriodMember1, OccupationsPatchRequestBody_rentPeriodMember2
*/
class OccupationsPatchRequestBody_rentPeriod implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OccupationsPatchRequestBody_rentPeriodMember1|null $occupationsPatchRequestBody_rentPeriodMember1 Composed type representation for type OccupationsPatchRequestBody_rentPeriodMember1
    */
    private ?OccupationsPatchRequestBody_rentPeriodMember1 $occupationsPatchRequestBody_rentPeriodMember1 = null;
    
    /**
     * @var OccupationsPatchRequestBody_rentPeriodMember2|null $occupationsPatchRequestBody_rentPeriodMember2 Composed type representation for type OccupationsPatchRequestBody_rentPeriodMember2
    */
    private ?OccupationsPatchRequestBody_rentPeriodMember2 $occupationsPatchRequestBody_rentPeriodMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPatchRequestBody_rentPeriod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPatchRequestBody_rentPeriod {
        $result = new OccupationsPatchRequestBody_rentPeriod();
        $result->setOccupationsPatchRequestBodyRentPeriodMember1(new OccupationsPatchRequestBody_rentPeriodMember1());
        $result->setOccupationsPatchRequestBodyRentPeriodMember2(new OccupationsPatchRequestBody_rentPeriodMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOccupationsPatchRequestBodyRentPeriodMember1() !== null || $this->getOccupationsPatchRequestBodyRentPeriodMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOccupationsPatchRequestBodyRentPeriodMember1(), $this->getOccupationsPatchRequestBodyRentPeriodMember2());
        }
        return [];
    }

    /**
     * Gets the OccupationsPatchRequestBody_rentPeriodMember1 property value. Composed type representation for type OccupationsPatchRequestBody_rentPeriodMember1
     * @return OccupationsPatchRequestBody_rentPeriodMember1|null
    */
    public function getOccupationsPatchRequestBodyRentPeriodMember1(): ?OccupationsPatchRequestBody_rentPeriodMember1 {
        return $this->occupationsPatchRequestBody_rentPeriodMember1;
    }

    /**
     * Gets the OccupationsPatchRequestBody_rentPeriodMember2 property value. Composed type representation for type OccupationsPatchRequestBody_rentPeriodMember2
     * @return OccupationsPatchRequestBody_rentPeriodMember2|null
    */
    public function getOccupationsPatchRequestBodyRentPeriodMember2(): ?OccupationsPatchRequestBody_rentPeriodMember2 {
        return $this->occupationsPatchRequestBody_rentPeriodMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOccupationsPatchRequestBodyRentPeriodMember1(), $this->getOccupationsPatchRequestBodyRentPeriodMember2());
    }

    /**
     * Sets the OccupationsPatchRequestBody_rentPeriodMember1 property value. Composed type representation for type OccupationsPatchRequestBody_rentPeriodMember1
     * @param OccupationsPatchRequestBody_rentPeriodMember1|null $value Value to set for the OccupationsPatchRequestBody_rentPeriodMember1 property.
    */
    public function setOccupationsPatchRequestBodyRentPeriodMember1(?OccupationsPatchRequestBody_rentPeriodMember1 $value): void {
        $this->occupationsPatchRequestBody_rentPeriodMember1 = $value;
    }

    /**
     * Sets the OccupationsPatchRequestBody_rentPeriodMember2 property value. Composed type representation for type OccupationsPatchRequestBody_rentPeriodMember2
     * @param OccupationsPatchRequestBody_rentPeriodMember2|null $value Value to set for the OccupationsPatchRequestBody_rentPeriodMember2 property.
    */
    public function setOccupationsPatchRequestBodyRentPeriodMember2(?OccupationsPatchRequestBody_rentPeriodMember2 $value): void {
        $this->occupationsPatchRequestBody_rentPeriodMember2 = $value;
    }

}
