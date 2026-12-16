<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ActivityGetResponse_googleMember1_lastDeletedAtMember1, DateTime
*/
class ActivityGetResponse_googleMember1_lastDeletedAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ActivityGetResponse_googleMember1_lastDeletedAtMember1|null $activityGetResponse_googleMember1_lastDeletedAtMember1 Composed type representation for type ActivityGetResponse_googleMember1_lastDeletedAtMember1
    */
    private ?ActivityGetResponse_googleMember1_lastDeletedAtMember1 $activityGetResponse_googleMember1_lastDeletedAtMember1 = null;
    
    /**
     * @var DateTime|null $dateTimeOffset Composed type representation for type DateTime
    */
    private ?DateTime $dateTimeOffset = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_googleMember1_lastDeletedAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_googleMember1_lastDeletedAt {
        $result = new ActivityGetResponse_googleMember1_lastDeletedAt();
        if ($parseNode->getDateTimeValue() !== null) {
            $result->setDateTimeOffset($parseNode->getDateTimeValue());
        } else {
            $result->setActivityGetResponseGoogleMember1LastDeletedAtMember1(new ActivityGetResponse_googleMember1_lastDeletedAtMember1());
        }
        return $result;
    }

    /**
     * Gets the activityGetResponse_googleMember1_lastDeletedAtMember1 property value. Composed type representation for type ActivityGetResponse_googleMember1_lastDeletedAtMember1
     * @return ActivityGetResponse_googleMember1_lastDeletedAtMember1|null
    */
    public function getActivityGetResponseGoogleMember1LastDeletedAtMember1(): ?ActivityGetResponse_googleMember1_lastDeletedAtMember1 {
        return $this->activityGetResponse_googleMember1_lastDeletedAtMember1;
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
        if ($this->getActivityGetResponseGoogleMember1LastDeletedAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getActivityGetResponseGoogleMember1LastDeletedAtMember1());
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
            $writer->writeObjectValue(null, $this->getActivityGetResponseGoogleMember1LastDeletedAtMember1());
        }
    }

    /**
     * Sets the activityGetResponse_googleMember1_lastDeletedAtMember1 property value. Composed type representation for type ActivityGetResponse_googleMember1_lastDeletedAtMember1
     * @param ActivityGetResponse_googleMember1_lastDeletedAtMember1|null $value Value to set for the activityGetResponse_googleMember1_lastDeletedAtMember1 property.
    */
    public function setActivityGetResponseGoogleMember1LastDeletedAtMember1(?ActivityGetResponse_googleMember1_lastDeletedAtMember1 $value): void {
        $this->activityGetResponse_googleMember1_lastDeletedAtMember1 = $value;
    }

    /**
     * Sets the DateTimeOffset property value. Composed type representation for type DateTime
     * @param DateTime|null $value Value to set for the DateTimeOffset property.
    */
    public function setDateTimeOffset(?DateTime $value): void {
        $this->dateTimeOffset = $value;
    }

}
