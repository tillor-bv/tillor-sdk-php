<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours\Overview;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes OverviewGetResponse_schedules_rangeMember1, OverviewGetResponse_schedules_rangeMember2
*/
class OverviewGetResponse_schedules_range implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var OverviewGetResponse_schedules_rangeMember1|null $overviewGetResponse_schedules_rangeMember1 Composed type representation for type OverviewGetResponse_schedules_rangeMember1
    */
    private ?OverviewGetResponse_schedules_rangeMember1 $overviewGetResponse_schedules_rangeMember1 = null;
    
    /**
     * @var OverviewGetResponse_schedules_rangeMember2|null $overviewGetResponse_schedules_rangeMember2 Composed type representation for type OverviewGetResponse_schedules_rangeMember2
    */
    private ?OverviewGetResponse_schedules_rangeMember2 $overviewGetResponse_schedules_rangeMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OverviewGetResponse_schedules_range
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OverviewGetResponse_schedules_range {
        $result = new OverviewGetResponse_schedules_range();
        $result->setOverviewGetResponseSchedulesRangeMember1(new OverviewGetResponse_schedules_rangeMember1());
        $result->setOverviewGetResponseSchedulesRangeMember2(new OverviewGetResponse_schedules_rangeMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOverviewGetResponseSchedulesRangeMember1() !== null || $this->getOverviewGetResponseSchedulesRangeMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOverviewGetResponseSchedulesRangeMember1(), $this->getOverviewGetResponseSchedulesRangeMember2());
        }
        return [];
    }

    /**
     * Gets the overviewGetResponse_schedules_rangeMember1 property value. Composed type representation for type OverviewGetResponse_schedules_rangeMember1
     * @return OverviewGetResponse_schedules_rangeMember1|null
    */
    public function getOverviewGetResponseSchedulesRangeMember1(): ?OverviewGetResponse_schedules_rangeMember1 {
        return $this->overviewGetResponse_schedules_rangeMember1;
    }

    /**
     * Gets the overviewGetResponse_schedules_rangeMember2 property value. Composed type representation for type OverviewGetResponse_schedules_rangeMember2
     * @return OverviewGetResponse_schedules_rangeMember2|null
    */
    public function getOverviewGetResponseSchedulesRangeMember2(): ?OverviewGetResponse_schedules_rangeMember2 {
        return $this->overviewGetResponse_schedules_rangeMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getOverviewGetResponseSchedulesRangeMember1(), $this->getOverviewGetResponseSchedulesRangeMember2());
    }

    /**
     * Sets the overviewGetResponse_schedules_rangeMember1 property value. Composed type representation for type OverviewGetResponse_schedules_rangeMember1
     * @param OverviewGetResponse_schedules_rangeMember1|null $value Value to set for the overviewGetResponse_schedules_rangeMember1 property.
    */
    public function setOverviewGetResponseSchedulesRangeMember1(?OverviewGetResponse_schedules_rangeMember1 $value): void {
        $this->overviewGetResponse_schedules_rangeMember1 = $value;
    }

    /**
     * Sets the overviewGetResponse_schedules_rangeMember2 property value. Composed type representation for type OverviewGetResponse_schedules_rangeMember2
     * @param OverviewGetResponse_schedules_rangeMember2|null $value Value to set for the overviewGetResponse_schedules_rangeMember2 property.
    */
    public function setOverviewGetResponseSchedulesRangeMember2(?OverviewGetResponse_schedules_rangeMember2 $value): void {
        $this->overviewGetResponse_schedules_rangeMember2 = $value;
    }

}
