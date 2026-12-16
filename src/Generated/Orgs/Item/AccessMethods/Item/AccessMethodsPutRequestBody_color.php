<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes AccessMethodsPutRequestBody_colorMember1, string
*/
class AccessMethodsPutRequestBody_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var AccessMethodsPutRequestBody_colorMember1|null $accessMethodsPutRequestBody_colorMember1 Composed type representation for type AccessMethodsPutRequestBody_colorMember1
    */
    private ?AccessMethodsPutRequestBody_colorMember1 $accessMethodsPutRequestBody_colorMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodsPutRequestBody_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodsPutRequestBody_color {
        $result = new AccessMethodsPutRequestBody_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setAccessMethodsPutRequestBodyColorMember1(new AccessMethodsPutRequestBody_colorMember1());
        }
        return $result;
    }

    /**
     * Gets the AccessMethodsPutRequestBody_colorMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_colorMember1
     * @return AccessMethodsPutRequestBody_colorMember1|null
    */
    public function getAccessMethodsPutRequestBodyColorMember1(): ?AccessMethodsPutRequestBody_colorMember1 {
        return $this->accessMethodsPutRequestBody_colorMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getAccessMethodsPutRequestBodyColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAccessMethodsPutRequestBodyColorMember1());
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
            $writer->writeObjectValue(null, $this->getAccessMethodsPutRequestBodyColorMember1());
        }
    }

    /**
     * Sets the AccessMethodsPutRequestBody_colorMember1 property value. Composed type representation for type AccessMethodsPutRequestBody_colorMember1
     * @param AccessMethodsPutRequestBody_colorMember1|null $value Value to set for the AccessMethodsPutRequestBody_colorMember1 property.
    */
    public function setAccessMethodsPutRequestBodyColorMember1(?AccessMethodsPutRequestBody_colorMember1 $value): void {
        $this->accessMethodsPutRequestBody_colorMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
