<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ActivityGetResponse_appleMember1, ActivityGetResponse_appleMember2
*/
class ActivityGetResponse_apple implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ActivityGetResponse_appleMember1|null $activityGetResponse_appleMember1 Composed type representation for type ActivityGetResponse_appleMember1
    */
    private ?ActivityGetResponse_appleMember1 $activityGetResponse_appleMember1 = null;
    
    /**
     * @var ActivityGetResponse_appleMember2|null $activityGetResponse_appleMember2 Composed type representation for type ActivityGetResponse_appleMember2
    */
    private ?ActivityGetResponse_appleMember2 $activityGetResponse_appleMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_apple
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_apple {
        $result = new ActivityGetResponse_apple();
        $result->setActivityGetResponseAppleMember1(new ActivityGetResponse_appleMember1());
        $result->setActivityGetResponseAppleMember2(new ActivityGetResponse_appleMember2());
        return $result;
    }

    /**
     * Gets the activityGetResponse_appleMember1 property value. Composed type representation for type ActivityGetResponse_appleMember1
     * @return ActivityGetResponse_appleMember1|null
    */
    public function getActivityGetResponseAppleMember1(): ?ActivityGetResponse_appleMember1 {
        return $this->activityGetResponse_appleMember1;
    }

    /**
     * Gets the activityGetResponse_appleMember2 property value. Composed type representation for type ActivityGetResponse_appleMember2
     * @return ActivityGetResponse_appleMember2|null
    */
    public function getActivityGetResponseAppleMember2(): ?ActivityGetResponse_appleMember2 {
        return $this->activityGetResponse_appleMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getActivityGetResponseAppleMember1() !== null || $this->getActivityGetResponseAppleMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getActivityGetResponseAppleMember1(), $this->getActivityGetResponseAppleMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getActivityGetResponseAppleMember1(), $this->getActivityGetResponseAppleMember2());
    }

    /**
     * Sets the activityGetResponse_appleMember1 property value. Composed type representation for type ActivityGetResponse_appleMember1
     * @param ActivityGetResponse_appleMember1|null $value Value to set for the activityGetResponse_appleMember1 property.
    */
    public function setActivityGetResponseAppleMember1(?ActivityGetResponse_appleMember1 $value): void {
        $this->activityGetResponse_appleMember1 = $value;
    }

    /**
     * Sets the activityGetResponse_appleMember2 property value. Composed type representation for type ActivityGetResponse_appleMember2
     * @param ActivityGetResponse_appleMember2|null $value Value to set for the activityGetResponse_appleMember2 property.
    */
    public function setActivityGetResponseAppleMember2(?ActivityGetResponse_appleMember2 $value): void {
        $this->activityGetResponse_appleMember2 = $value;
    }

}
