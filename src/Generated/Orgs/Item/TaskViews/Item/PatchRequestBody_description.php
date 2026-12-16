<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PatchRequestBody_descriptionMember1, string
*/
class PatchRequestBody_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PatchRequestBody_descriptionMember1|null $patchRequestBody_descriptionMember1 Composed type representation for type PatchRequestBody_descriptionMember1
    */
    private ?PatchRequestBody_descriptionMember1 $patchRequestBody_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchRequestBody_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchRequestBody_description {
        $result = new PatchRequestBody_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPatchRequestBodyDescriptionMember1(new PatchRequestBody_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPatchRequestBodyDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPatchRequestBodyDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the PatchRequestBody_descriptionMember1 property value. Composed type representation for type PatchRequestBody_descriptionMember1
     * @return PatchRequestBody_descriptionMember1|null
    */
    public function getPatchRequestBodyDescriptionMember1(): ?PatchRequestBody_descriptionMember1 {
        return $this->patchRequestBody_descriptionMember1;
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
            $writer->writeObjectValue(null, $this->getPatchRequestBodyDescriptionMember1());
        }
    }

    /**
     * Sets the PatchRequestBody_descriptionMember1 property value. Composed type representation for type PatchRequestBody_descriptionMember1
     * @param PatchRequestBody_descriptionMember1|null $value Value to set for the PatchRequestBody_descriptionMember1 property.
    */
    public function setPatchRequestBodyDescriptionMember1(?PatchRequestBody_descriptionMember1 $value): void {
        $this->patchRequestBody_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
