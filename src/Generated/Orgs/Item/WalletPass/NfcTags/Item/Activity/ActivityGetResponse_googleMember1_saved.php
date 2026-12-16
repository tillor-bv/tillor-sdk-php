<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ActivityGetResponse_googleMember1_savedMember1, bool
*/
class ActivityGetResponse_googleMember1_saved implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ActivityGetResponse_googleMember1_savedMember1|null $activityGetResponse_googleMember1_savedMember1 Composed type representation for type ActivityGetResponse_googleMember1_savedMember1
    */
    private ?ActivityGetResponse_googleMember1_savedMember1 $activityGetResponse_googleMember1_savedMember1 = null;
    
    /**
     * @var bool|null $boolean Composed type representation for type bool
    */
    private ?bool $boolean = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_googleMember1_saved
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_googleMember1_saved {
        $result = new ActivityGetResponse_googleMember1_saved();
        if ($parseNode->getBooleanValue() !== null) {
            $result->setBoolean($parseNode->getBooleanValue());
        } else {
            $result->setActivityGetResponseGoogleMember1SavedMember1(new ActivityGetResponse_googleMember1_savedMember1());
        }
        return $result;
    }

    /**
     * Gets the activityGetResponse_googleMember1_savedMember1 property value. Composed type representation for type ActivityGetResponse_googleMember1_savedMember1
     * @return ActivityGetResponse_googleMember1_savedMember1|null
    */
    public function getActivityGetResponseGoogleMember1SavedMember1(): ?ActivityGetResponse_googleMember1_savedMember1 {
        return $this->activityGetResponse_googleMember1_savedMember1;
    }

    /**
     * Gets the boolean property value. Composed type representation for type bool
     * @return bool|null
    */
    public function getBoolean(): ?bool {
        return $this->boolean;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getActivityGetResponseGoogleMember1SavedMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getActivityGetResponseGoogleMember1SavedMember1());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getBoolean() !== null) {
            $writer->writeBooleanValue(null, $this->getBoolean());
        } else {
            $writer->writeObjectValue(null, $this->getActivityGetResponseGoogleMember1SavedMember1());
        }
    }

    /**
     * Sets the activityGetResponse_googleMember1_savedMember1 property value. Composed type representation for type ActivityGetResponse_googleMember1_savedMember1
     * @param ActivityGetResponse_googleMember1_savedMember1|null $value Value to set for the activityGetResponse_googleMember1_savedMember1 property.
    */
    public function setActivityGetResponseGoogleMember1SavedMember1(?ActivityGetResponse_googleMember1_savedMember1 $value): void {
        $this->activityGetResponse_googleMember1_savedMember1 = $value;
    }

    /**
     * Sets the boolean property value. Composed type representation for type bool
     * @param bool|null $value Value to set for the boolean property.
    */
    public function setBoolean(?bool $value): void {
        $this->boolean = $value;
    }

}
