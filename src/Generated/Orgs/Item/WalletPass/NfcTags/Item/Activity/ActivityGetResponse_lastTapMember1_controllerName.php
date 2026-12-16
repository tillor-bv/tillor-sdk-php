<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ActivityGetResponse_lastTapMember1_controllerNameMember1, string
*/
class ActivityGetResponse_lastTapMember1_controllerName implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ActivityGetResponse_lastTapMember1_controllerNameMember1|null $activityGetResponse_lastTapMember1_controllerNameMember1 Composed type representation for type ActivityGetResponse_lastTapMember1_controllerNameMember1
    */
    private ?ActivityGetResponse_lastTapMember1_controllerNameMember1 $activityGetResponse_lastTapMember1_controllerNameMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_lastTapMember1_controllerName
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_lastTapMember1_controllerName {
        $result = new ActivityGetResponse_lastTapMember1_controllerName();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setActivityGetResponseLastTapMember1ControllerNameMember1(new ActivityGetResponse_lastTapMember1_controllerNameMember1());
        }
        return $result;
    }

    /**
     * Gets the activityGetResponse_lastTapMember1_controllerNameMember1 property value. Composed type representation for type ActivityGetResponse_lastTapMember1_controllerNameMember1
     * @return ActivityGetResponse_lastTapMember1_controllerNameMember1|null
    */
    public function getActivityGetResponseLastTapMember1ControllerNameMember1(): ?ActivityGetResponse_lastTapMember1_controllerNameMember1 {
        return $this->activityGetResponse_lastTapMember1_controllerNameMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getActivityGetResponseLastTapMember1ControllerNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getActivityGetResponseLastTapMember1ControllerNameMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getActivityGetResponseLastTapMember1ControllerNameMember1());
        }
    }

    /**
     * Sets the activityGetResponse_lastTapMember1_controllerNameMember1 property value. Composed type representation for type ActivityGetResponse_lastTapMember1_controllerNameMember1
     * @param ActivityGetResponse_lastTapMember1_controllerNameMember1|null $value Value to set for the activityGetResponse_lastTapMember1_controllerNameMember1 property.
    */
    public function setActivityGetResponseLastTapMember1ControllerNameMember1(?ActivityGetResponse_lastTapMember1_controllerNameMember1 $value): void {
        $this->activityGetResponse_lastTapMember1_controllerNameMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
