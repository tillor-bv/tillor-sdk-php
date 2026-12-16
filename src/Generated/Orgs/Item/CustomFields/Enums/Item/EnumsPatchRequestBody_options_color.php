<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Enums\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EnumsPatchRequestBody_options_colorMember1, string
*/
class EnumsPatchRequestBody_options_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var EnumsPatchRequestBody_options_colorMember1|null $enumsPatchRequestBody_options_colorMember1 Composed type representation for type EnumsPatchRequestBody_options_colorMember1
    */
    private ?EnumsPatchRequestBody_options_colorMember1 $enumsPatchRequestBody_options_colorMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EnumsPatchRequestBody_options_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EnumsPatchRequestBody_options_color {
        $result = new EnumsPatchRequestBody_options_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setEnumsPatchRequestBodyOptionsColorMember1(new EnumsPatchRequestBody_options_colorMember1());
        }
        return $result;
    }

    /**
     * Gets the EnumsPatchRequestBody_options_colorMember1 property value. Composed type representation for type EnumsPatchRequestBody_options_colorMember1
     * @return EnumsPatchRequestBody_options_colorMember1|null
    */
    public function getEnumsPatchRequestBodyOptionsColorMember1(): ?EnumsPatchRequestBody_options_colorMember1 {
        return $this->enumsPatchRequestBody_options_colorMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEnumsPatchRequestBodyOptionsColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEnumsPatchRequestBodyOptionsColorMember1());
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
            $writer->writeObjectValue(null, $this->getEnumsPatchRequestBodyOptionsColorMember1());
        }
    }

    /**
     * Sets the EnumsPatchRequestBody_options_colorMember1 property value. Composed type representation for type EnumsPatchRequestBody_options_colorMember1
     * @param EnumsPatchRequestBody_options_colorMember1|null $value Value to set for the EnumsPatchRequestBody_options_colorMember1 property.
    */
    public function setEnumsPatchRequestBodyOptionsColorMember1(?EnumsPatchRequestBody_options_colorMember1 $value): void {
        $this->enumsPatchRequestBody_options_colorMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
