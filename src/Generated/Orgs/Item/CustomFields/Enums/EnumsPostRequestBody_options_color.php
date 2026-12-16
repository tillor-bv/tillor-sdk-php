<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Enums;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes EnumsPostRequestBody_options_colorMember1, string
*/
class EnumsPostRequestBody_options_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var EnumsPostRequestBody_options_colorMember1|null $enumsPostRequestBody_options_colorMember1 Composed type representation for type EnumsPostRequestBody_options_colorMember1
    */
    private ?EnumsPostRequestBody_options_colorMember1 $enumsPostRequestBody_options_colorMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EnumsPostRequestBody_options_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EnumsPostRequestBody_options_color {
        $result = new EnumsPostRequestBody_options_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setEnumsPostRequestBodyOptionsColorMember1(new EnumsPostRequestBody_options_colorMember1());
        }
        return $result;
    }

    /**
     * Gets the enumsPostRequestBody_options_colorMember1 property value. Composed type representation for type EnumsPostRequestBody_options_colorMember1
     * @return EnumsPostRequestBody_options_colorMember1|null
    */
    public function getEnumsPostRequestBodyOptionsColorMember1(): ?EnumsPostRequestBody_options_colorMember1 {
        return $this->enumsPostRequestBody_options_colorMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getEnumsPostRequestBodyOptionsColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getEnumsPostRequestBodyOptionsColorMember1());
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
            $writer->writeObjectValue(null, $this->getEnumsPostRequestBodyOptionsColorMember1());
        }
    }

    /**
     * Sets the enumsPostRequestBody_options_colorMember1 property value. Composed type representation for type EnumsPostRequestBody_options_colorMember1
     * @param EnumsPostRequestBody_options_colorMember1|null $value Value to set for the enumsPostRequestBody_options_colorMember1 property.
    */
    public function setEnumsPostRequestBodyOptionsColorMember1(?EnumsPostRequestBody_options_colorMember1 $value): void {
        $this->enumsPostRequestBody_options_colorMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
