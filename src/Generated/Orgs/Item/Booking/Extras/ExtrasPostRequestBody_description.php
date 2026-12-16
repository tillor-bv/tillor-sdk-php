<?php

namespace Tillor\Generated\Orgs\Item\Booking\Extras;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ExtrasPostRequestBody_descriptionMember1, string
*/
class ExtrasPostRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ExtrasPostRequestBody_descriptionMember1|null $extrasPostRequestBody_descriptionMember1 Composed type representation for type ExtrasPostRequestBody_descriptionMember1
    */
    private ?ExtrasPostRequestBody_descriptionMember1 $extrasPostRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtrasPostRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtrasPostRequestBody_description {
        $result = new ExtrasPostRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setExtrasPostRequestBodyDescriptionMember1(new ExtrasPostRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the extrasPostRequestBody_descriptionMember1 property value. Composed type representation for type ExtrasPostRequestBody_descriptionMember1
     * @return ExtrasPostRequestBody_descriptionMember1|null
    */
    public function getExtrasPostRequestBodyDescriptionMember1(): ?ExtrasPostRequestBody_descriptionMember1 {
        return $this->extrasPostRequestBody_descriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getExtrasPostRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getExtrasPostRequestBodyDescriptionMember1());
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
            $writer->writeObjectValue(null, $this->getExtrasPostRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the extrasPostRequestBody_descriptionMember1 property value. Composed type representation for type ExtrasPostRequestBody_descriptionMember1
     * @param ExtrasPostRequestBody_descriptionMember1|null $value Value to set for the extrasPostRequestBody_descriptionMember1 property.
    */
    public function setExtrasPostRequestBodyDescriptionMember1(?ExtrasPostRequestBody_descriptionMember1 $value): void {
        $this->extrasPostRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
