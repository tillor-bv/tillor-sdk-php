<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Activity;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ActivityGetResponse_addedFrom_modelMember1, string
*/
class ActivityGetResponse_addedFrom_model implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ActivityGetResponse_addedFrom_modelMember1|null $activityGetResponse_addedFrom_modelMember1 Composed type representation for type ActivityGetResponse_addedFrom_modelMember1
    */
    private ?ActivityGetResponse_addedFrom_modelMember1 $activityGetResponse_addedFrom_modelMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ActivityGetResponse_addedFrom_model
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ActivityGetResponse_addedFrom_model {
        $result = new ActivityGetResponse_addedFrom_model();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setActivityGetResponseAddedFromModelMember1(new ActivityGetResponse_addedFrom_modelMember1());
        }
        return $result;
    }

    /**
     * Gets the activityGetResponse_addedFrom_modelMember1 property value. Composed type representation for type ActivityGetResponse_addedFrom_modelMember1
     * @return ActivityGetResponse_addedFrom_modelMember1|null
    */
    public function getActivityGetResponseAddedFromModelMember1(): ?ActivityGetResponse_addedFrom_modelMember1 {
        return $this->activityGetResponse_addedFrom_modelMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getActivityGetResponseAddedFromModelMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getActivityGetResponseAddedFromModelMember1());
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
            $writer->writeObjectValue(null, $this->getActivityGetResponseAddedFromModelMember1());
        }
    }

    /**
     * Sets the activityGetResponse_addedFrom_modelMember1 property value. Composed type representation for type ActivityGetResponse_addedFrom_modelMember1
     * @param ActivityGetResponse_addedFrom_modelMember1|null $value Value to set for the activityGetResponse_addedFrom_modelMember1 property.
    */
    public function setActivityGetResponseAddedFromModelMember1(?ActivityGetResponse_addedFrom_modelMember1 $value): void {
        $this->activityGetResponse_addedFrom_modelMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
