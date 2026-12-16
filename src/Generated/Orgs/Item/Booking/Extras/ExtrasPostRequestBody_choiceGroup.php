<?php

namespace Tillor\Generated\Orgs\Item\Booking\Extras;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ExtrasPostRequestBody_choiceGroupMember1, string
*/
class ExtrasPostRequestBody_choiceGroup implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ExtrasPostRequestBody_choiceGroupMember1|null $extrasPostRequestBody_choiceGroupMember1 Composed type representation for type ExtrasPostRequestBody_choiceGroupMember1
    */
    private ?ExtrasPostRequestBody_choiceGroupMember1 $extrasPostRequestBody_choiceGroupMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtrasPostRequestBody_choiceGroup
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtrasPostRequestBody_choiceGroup {
        $result = new ExtrasPostRequestBody_choiceGroup();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setExtrasPostRequestBodyChoiceGroupMember1(new ExtrasPostRequestBody_choiceGroupMember1());
        }
        return $result;
    }

    /**
     * Gets the extrasPostRequestBody_choiceGroupMember1 property value. Composed type representation for type ExtrasPostRequestBody_choiceGroupMember1
     * @return ExtrasPostRequestBody_choiceGroupMember1|null
    */
    public function getExtrasPostRequestBodyChoiceGroupMember1(): ?ExtrasPostRequestBody_choiceGroupMember1 {
        return $this->extrasPostRequestBody_choiceGroupMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExtrasPostRequestBodyChoiceGroupMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExtrasPostRequestBodyChoiceGroupMember1());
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
            $writer->writeObjectValue(null, $this->getExtrasPostRequestBodyChoiceGroupMember1());
        }
    }

    /**
     * Sets the extrasPostRequestBody_choiceGroupMember1 property value. Composed type representation for type ExtrasPostRequestBody_choiceGroupMember1
     * @param ExtrasPostRequestBody_choiceGroupMember1|null $value Value to set for the extrasPostRequestBody_choiceGroupMember1 property.
    */
    public function setExtrasPostRequestBodyChoiceGroupMember1(?ExtrasPostRequestBody_choiceGroupMember1 $value): void {
        $this->extrasPostRequestBody_choiceGroupMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
