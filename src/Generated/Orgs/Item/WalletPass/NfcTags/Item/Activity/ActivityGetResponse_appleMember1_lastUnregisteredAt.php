<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ActivityGetResponse_appleMember1_lastUnregisteredAtMember1, DateTime
*/
class ActivityGetResponse_appleMember1_lastUnregisteredAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ActivityGetResponse_appleMember1_lastUnregisteredAtMember1|null $activityGetResponse_appleMember1_lastUnregisteredAtMember1 Composed type representation for type ActivityGetResponse_appleMember1_lastUnregisteredAtMember1
    */
    private ?ActivityGetResponse_appleMember1_lastUnregisteredAtMember1 $activityGetResponse_appleMember1_lastUnregisteredAtMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_appleMember1_lastUnregisteredAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_appleMember1_lastUnregisteredAt {
        $result = new ActivityGetResponse_appleMember1_lastUnregisteredAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setActivityGetResponseAppleMember1LastUnregisteredAtMember1(new ActivityGetResponse_appleMember1_lastUnregisteredAtMember1());
        }
        return $result;
    }

    /**
     * Gets the activityGetResponse_appleMember1_lastUnregisteredAtMember1 property value. Composed type representation for type ActivityGetResponse_appleMember1_lastUnregisteredAtMember1
     * @return ActivityGetResponse_appleMember1_lastUnregisteredAtMember1|null
    */
    public function getActivityGetResponseAppleMember1LastUnregisteredAtMember1(): ?ActivityGetResponse_appleMember1_lastUnregisteredAtMember1 {
        return $this->activityGetResponse_appleMember1_lastUnregisteredAtMember1;
    }

    /**
     * Gets the DateTimeOffset property value. Composed type representation for type DateTime
     * @return DateTime|null
    */
    public function getDateTimeOffset(): ?DateTime {
        return $this->dateTimeOffset;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getActivityGetResponseAppleMember1LastUnregisteredAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getActivityGetResponseAppleMember1LastUnregisteredAtMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getDateTimeOffset() !== null) {
            $writer->writeDateTimeValue(null, $this->getDateTimeOffset());
        } else {
            $writer->writeObjectValue(null, $this->getActivityGetResponseAppleMember1LastUnregisteredAtMember1());
        }
    }

    /**
     * Sets the activityGetResponse_appleMember1_lastUnregisteredAtMember1 property value. Composed type representation for type ActivityGetResponse_appleMember1_lastUnregisteredAtMember1
     * @param ActivityGetResponse_appleMember1_lastUnregisteredAtMember1|null $value Value to set for the activityGetResponse_appleMember1_lastUnregisteredAtMember1 property.
    */
    public function setActivityGetResponseAppleMember1LastUnregisteredAtMember1(?ActivityGetResponse_appleMember1_lastUnregisteredAtMember1 $value): void {
        $this->activityGetResponse_appleMember1_lastUnregisteredAtMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
