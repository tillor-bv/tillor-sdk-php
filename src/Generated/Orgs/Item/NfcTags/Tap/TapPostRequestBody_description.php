<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Tap;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TapPostRequestBody_descriptionMember1
*/
class TapPostRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TapPostRequestBody_descriptionMember1|null $tapPostRequestBody_descriptionMember1 Composed type representation for type TapPostRequestBody_descriptionMember1
    */
    private ?TapPostRequestBody_descriptionMember1 $tapPostRequestBody_descriptionMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TapPostRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TapPostRequestBody_description {
        $result = new TapPostRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTapPostRequestBodyDescriptionMember1(new TapPostRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTapPostRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTapPostRequestBodyDescriptionMember1());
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
     * Gets the tapPostRequestBody_descriptionMember1 property value. Composed type representation for type TapPostRequestBody_descriptionMember1
     * @return TapPostRequestBody_descriptionMember1|null
    */
    public function getTapPostRequestBodyDescriptionMember1(): ?TapPostRequestBody_descriptionMember1 {
        return $this->tapPostRequestBody_descriptionMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTapPostRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the tapPostRequestBody_descriptionMember1 property value. Composed type representation for type TapPostRequestBody_descriptionMember1
     * @param TapPostRequestBody_descriptionMember1|null $value Value to set for the tapPostRequestBody_descriptionMember1 property.
    */
    public function setTapPostRequestBodyDescriptionMember1(?TapPostRequestBody_descriptionMember1 $value): void {
        $this->tapPostRequestBody_descriptionMember1 = $value;
    }

}
