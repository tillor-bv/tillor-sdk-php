<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PatchRequestBody_colorMember1, string
*/
class PatchRequestBody_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PatchRequestBody_colorMember1|null $patchRequestBody_colorMember1 Composed type representation for type PatchRequestBody_colorMember1
    */
    private ?PatchRequestBody_colorMember1 $patchRequestBody_colorMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchRequestBody_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchRequestBody_color {
        $result = new PatchRequestBody_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPatchRequestBodyColorMember1(new PatchRequestBody_colorMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPatchRequestBodyColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPatchRequestBodyColorMember1());
        }
        return [];
    }

    /**
     * Gets the PatchRequestBody_colorMember1 property value. Composed type representation for type PatchRequestBody_colorMember1
     * @return PatchRequestBody_colorMember1|null
    */
    public function getPatchRequestBodyColorMember1(): ?PatchRequestBody_colorMember1 {
        return $this->patchRequestBody_colorMember1;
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
            $writer->writeObjectValue(null, $this->getPatchRequestBodyColorMember1());
        }
    }

    /**
     * Sets the PatchRequestBody_colorMember1 property value. Composed type representation for type PatchRequestBody_colorMember1
     * @param PatchRequestBody_colorMember1|null $value Value to set for the PatchRequestBody_colorMember1 property.
    */
    public function setPatchRequestBodyColorMember1(?PatchRequestBody_colorMember1 $value): void {
        $this->patchRequestBody_colorMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
