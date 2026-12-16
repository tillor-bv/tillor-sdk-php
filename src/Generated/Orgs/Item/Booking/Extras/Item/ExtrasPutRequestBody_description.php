<?php

namespace Tillor\Generated\Orgs\Item\Booking\Extras\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ExtrasPutRequestBody_descriptionMember1, string
*/
class ExtrasPutRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ExtrasPutRequestBody_descriptionMember1|null $extrasPutRequestBody_descriptionMember1 Composed type representation for type ExtrasPutRequestBody_descriptionMember1
    */
    private ?ExtrasPutRequestBody_descriptionMember1 $extrasPutRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtrasPutRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtrasPutRequestBody_description {
        $result = new ExtrasPutRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setExtrasPutRequestBodyDescriptionMember1(new ExtrasPutRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the ExtrasPutRequestBody_descriptionMember1 property value. Composed type representation for type ExtrasPutRequestBody_descriptionMember1
     * @return ExtrasPutRequestBody_descriptionMember1|null
    */
    public function getExtrasPutRequestBodyDescriptionMember1(): ?ExtrasPutRequestBody_descriptionMember1 {
        return $this->extrasPutRequestBody_descriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExtrasPutRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExtrasPutRequestBodyDescriptionMember1());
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
            $writer->writeObjectValue(null, $this->getExtrasPutRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the ExtrasPutRequestBody_descriptionMember1 property value. Composed type representation for type ExtrasPutRequestBody_descriptionMember1
     * @param ExtrasPutRequestBody_descriptionMember1|null $value Value to set for the ExtrasPutRequestBody_descriptionMember1 property.
    */
    public function setExtrasPutRequestBodyDescriptionMember1(?ExtrasPutRequestBody_descriptionMember1 $value): void {
        $this->extrasPutRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
