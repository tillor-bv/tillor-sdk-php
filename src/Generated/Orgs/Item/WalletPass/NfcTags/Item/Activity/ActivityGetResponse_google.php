<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ActivityGetResponse_googleMember1, ActivityGetResponse_googleMember2
*/
class ActivityGetResponse_google implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ActivityGetResponse_googleMember1|null $activityGetResponse_googleMember1 Composed type representation for type ActivityGetResponse_googleMember1
    */
    private ?ActivityGetResponse_googleMember1 $activityGetResponse_googleMember1 = null;
    
    /**
     * @var ActivityGetResponse_googleMember2|null $activityGetResponse_googleMember2 Composed type representation for type ActivityGetResponse_googleMember2
    */
    private ?ActivityGetResponse_googleMember2 $activityGetResponse_googleMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_google
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_google {
        $result = new ActivityGetResponse_google();
        $result->setActivityGetResponseGoogleMember1(new ActivityGetResponse_googleMember1());
        $result->setActivityGetResponseGoogleMember2(new ActivityGetResponse_googleMember2());
        return $result;
    }

    /**
     * Gets the activityGetResponse_googleMember1 property value. Composed type representation for type ActivityGetResponse_googleMember1
     * @return ActivityGetResponse_googleMember1|null
    */
    public function getActivityGetResponseGoogleMember1(): ?ActivityGetResponse_googleMember1 {
        return $this->activityGetResponse_googleMember1;
    }

    /**
     * Gets the activityGetResponse_googleMember2 property value. Composed type representation for type ActivityGetResponse_googleMember2
     * @return ActivityGetResponse_googleMember2|null
    */
    public function getActivityGetResponseGoogleMember2(): ?ActivityGetResponse_googleMember2 {
        return $this->activityGetResponse_googleMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getActivityGetResponseGoogleMember1() !== null || $this->getActivityGetResponseGoogleMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getActivityGetResponseGoogleMember1(), $this->getActivityGetResponseGoogleMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getActivityGetResponseGoogleMember1(), $this->getActivityGetResponseGoogleMember2());
    }

    /**
     * Sets the activityGetResponse_googleMember1 property value. Composed type representation for type ActivityGetResponse_googleMember1
     * @param ActivityGetResponse_googleMember1|null $value Value to set for the activityGetResponse_googleMember1 property.
    */
    public function setActivityGetResponseGoogleMember1(?ActivityGetResponse_googleMember1 $value): void {
        $this->activityGetResponse_googleMember1 = $value;
    }

    /**
     * Sets the activityGetResponse_googleMember2 property value. Composed type representation for type ActivityGetResponse_googleMember2
     * @param ActivityGetResponse_googleMember2|null $value Value to set for the activityGetResponse_googleMember2 property.
    */
    public function setActivityGetResponseGoogleMember2(?ActivityGetResponse_googleMember2 $value): void {
        $this->activityGetResponse_googleMember2 = $value;
    }

}
