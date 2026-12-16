<?php

namespace Tillor\Generated\Orgs\Item\Booking\Extras\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ExtrasPutRequestBody_choiceGroupMember1, string
*/
class ExtrasPutRequestBody_choiceGroup implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ExtrasPutRequestBody_choiceGroupMember1|null $extrasPutRequestBody_choiceGroupMember1 Composed type representation for type ExtrasPutRequestBody_choiceGroupMember1
    */
    private ?ExtrasPutRequestBody_choiceGroupMember1 $extrasPutRequestBody_choiceGroupMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtrasPutRequestBody_choiceGroup
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtrasPutRequestBody_choiceGroup {
        $result = new ExtrasPutRequestBody_choiceGroup();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setExtrasPutRequestBodyChoiceGroupMember1(new ExtrasPutRequestBody_choiceGroupMember1());
        }
        return $result;
    }

    /**
     * Gets the ExtrasPutRequestBody_choiceGroupMember1 property value. Composed type representation for type ExtrasPutRequestBody_choiceGroupMember1
     * @return ExtrasPutRequestBody_choiceGroupMember1|null
    */
    public function getExtrasPutRequestBodyChoiceGroupMember1(): ?ExtrasPutRequestBody_choiceGroupMember1 {
        return $this->extrasPutRequestBody_choiceGroupMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExtrasPutRequestBodyChoiceGroupMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExtrasPutRequestBodyChoiceGroupMember1());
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
            $writer->writeObjectValue(null, $this->getExtrasPutRequestBodyChoiceGroupMember1());
        }
    }

    /**
     * Sets the ExtrasPutRequestBody_choiceGroupMember1 property value. Composed type representation for type ExtrasPutRequestBody_choiceGroupMember1
     * @param ExtrasPutRequestBody_choiceGroupMember1|null $value Value to set for the ExtrasPutRequestBody_choiceGroupMember1 property.
    */
    public function setExtrasPutRequestBodyChoiceGroupMember1(?ExtrasPutRequestBody_choiceGroupMember1 $value): void {
        $this->extrasPutRequestBody_choiceGroupMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
