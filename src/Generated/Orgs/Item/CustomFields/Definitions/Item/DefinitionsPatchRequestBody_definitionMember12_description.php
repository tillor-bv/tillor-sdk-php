<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPatchRequestBody_definitionMember12_descriptionMember1, string
*/
class DefinitionsPatchRequestBody_definitionMember12_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DefinitionsPatchRequestBody_definitionMember12_descriptionMember1|null $definitionsPatchRequestBody_definitionMember12_descriptionMember1 Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_descriptionMember1
    */
    private ?DefinitionsPatchRequestBody_definitionMember12_descriptionMember1 $definitionsPatchRequestBody_definitionMember12_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember12_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember12_description {
        $result = new DefinitionsPatchRequestBody_definitionMember12_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setDefinitionsPatchRequestBodyDefinitionMember12DescriptionMember1(new DefinitionsPatchRequestBody_definitionMember12_descriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember12_descriptionMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_descriptionMember1
     * @return DefinitionsPatchRequestBody_definitionMember12_descriptionMember1|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember12DescriptionMember1(): ?DefinitionsPatchRequestBody_definitionMember12_descriptionMember1 {
        return $this->definitionsPatchRequestBody_definitionMember12_descriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPatchRequestBodyDefinitionMember12DescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPatchRequestBodyDefinitionMember12DescriptionMember1());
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
            $writer->writeObjectValue(null, $this->getDefinitionsPatchRequestBodyDefinitionMember12DescriptionMember1());
        }
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember12_descriptionMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_descriptionMember1
     * @param DefinitionsPatchRequestBody_definitionMember12_descriptionMember1|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember12_descriptionMember1 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember12DescriptionMember1(?DefinitionsPatchRequestBody_definitionMember12_descriptionMember1 $value): void {
        $this->definitionsPatchRequestBody_definitionMember12_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
