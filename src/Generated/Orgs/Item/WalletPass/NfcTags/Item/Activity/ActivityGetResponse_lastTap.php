<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ActivityGetResponse_lastTapMember1, ActivityGetResponse_lastTapMember2
*/
class ActivityGetResponse_lastTap implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ActivityGetResponse_lastTapMember1|null $activityGetResponse_lastTapMember1 Composed type representation for type ActivityGetResponse_lastTapMember1
    */
    private ?ActivityGetResponse_lastTapMember1 $activityGetResponse_lastTapMember1 = null;
    
    /**
     * @var ActivityGetResponse_lastTapMember2|null $activityGetResponse_lastTapMember2 Composed type representation for type ActivityGetResponse_lastTapMember2
    */
    private ?ActivityGetResponse_lastTapMember2 $activityGetResponse_lastTapMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_lastTap
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_lastTap {
        $result = new ActivityGetResponse_lastTap();
        $result->setActivityGetResponseLastTapMember1(new ActivityGetResponse_lastTapMember1());
        $result->setActivityGetResponseLastTapMember2(new ActivityGetResponse_lastTapMember2());
        return $result;
    }

    /**
     * Gets the activityGetResponse_lastTapMember1 property value. Composed type representation for type ActivityGetResponse_lastTapMember1
     * @return ActivityGetResponse_lastTapMember1|null
    */
    public function getActivityGetResponseLastTapMember1(): ?ActivityGetResponse_lastTapMember1 {
        return $this->activityGetResponse_lastTapMember1;
    }

    /**
     * Gets the activityGetResponse_lastTapMember2 property value. Composed type representation for type ActivityGetResponse_lastTapMember2
     * @return ActivityGetResponse_lastTapMember2|null
    */
    public function getActivityGetResponseLastTapMember2(): ?ActivityGetResponse_lastTapMember2 {
        return $this->activityGetResponse_lastTapMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getActivityGetResponseLastTapMember1() !== null || $this->getActivityGetResponseLastTapMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getActivityGetResponseLastTapMember1(), $this->getActivityGetResponseLastTapMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getActivityGetResponseLastTapMember1(), $this->getActivityGetResponseLastTapMember2());
    }

    /**
     * Sets the activityGetResponse_lastTapMember1 property value. Composed type representation for type ActivityGetResponse_lastTapMember1
     * @param ActivityGetResponse_lastTapMember1|null $value Value to set for the activityGetResponse_lastTapMember1 property.
    */
    public function setActivityGetResponseLastTapMember1(?ActivityGetResponse_lastTapMember1 $value): void {
        $this->activityGetResponse_lastTapMember1 = $value;
    }

    /**
     * Sets the activityGetResponse_lastTapMember2 property value. Composed type representation for type ActivityGetResponse_lastTapMember2
     * @param ActivityGetResponse_lastTapMember2|null $value Value to set for the activityGetResponse_lastTapMember2 property.
    */
    public function setActivityGetResponseLastTapMember2(?ActivityGetResponse_lastTapMember2 $value): void {
        $this->activityGetResponse_lastTapMember2 = $value;
    }

}
