<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPostRequestBody_definitionMember13_descriptionMember1, string
*/
class DefinitionsPostRequestBody_definitionMember13_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DefinitionsPostRequestBody_definitionMember13_descriptionMember1|null $definitionsPostRequestBody_definitionMember13_descriptionMember1 Composed type representation for type DefinitionsPostRequestBody_definitionMember13_descriptionMember1
    */
    private ?DefinitionsPostRequestBody_definitionMember13_descriptionMember1 $definitionsPostRequestBody_definitionMember13_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPostRequestBody_definitionMember13_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPostRequestBody_definitionMember13_description {
        $result = new DefinitionsPostRequestBody_definitionMember13_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setDefinitionsPostRequestBodyDefinitionMember13DescriptionMember1(new DefinitionsPostRequestBody_definitionMember13_descriptionMember1());
        }
        return $result;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember13_descriptionMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember13_descriptionMember1
     * @return DefinitionsPostRequestBody_definitionMember13_descriptionMember1|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember13DescriptionMember1(): ?DefinitionsPostRequestBody_definitionMember13_descriptionMember1 {
        return $this->definitionsPostRequestBody_definitionMember13_descriptionMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPostRequestBodyDefinitionMember13DescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPostRequestBodyDefinitionMember13DescriptionMember1());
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
            $writer->writeObjectValue(null, $this->getDefinitionsPostRequestBodyDefinitionMember13DescriptionMember1());
        }
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember13_descriptionMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember13_descriptionMember1
     * @param DefinitionsPostRequestBody_definitionMember13_descriptionMember1|null $value Value to set for the definitionsPostRequestBody_definitionMember13_descriptionMember1 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember13DescriptionMember1(?DefinitionsPostRequestBody_definitionMember13_descriptionMember1 $value): void {
        $this->definitionsPostRequestBody_definitionMember13_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
