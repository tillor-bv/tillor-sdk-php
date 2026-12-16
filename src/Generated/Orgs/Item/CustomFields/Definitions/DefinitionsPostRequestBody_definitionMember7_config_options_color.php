<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1, string
*/
class DefinitionsPostRequestBody_definitionMember7_config_options_color implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1|null $definitionsPostRequestBody_definitionMember7_config_options_colorMember1 Composed type representation for type DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1
    */
    private ?DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1 $definitionsPostRequestBody_definitionMember7_config_options_colorMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPostRequestBody_definitionMember7_config_options_color
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPostRequestBody_definitionMember7_config_options_color {
        $result = new DefinitionsPostRequestBody_definitionMember7_config_options_color();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setDefinitionsPostRequestBodyDefinitionMember7ConfigOptionsColorMember1(new DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1());
        }
        return $result;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember7_config_options_colorMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1
     * @return DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember7ConfigOptionsColorMember1(): ?DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1 {
        return $this->definitionsPostRequestBody_definitionMember7_config_options_colorMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPostRequestBodyDefinitionMember7ConfigOptionsColorMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPostRequestBodyDefinitionMember7ConfigOptionsColorMember1());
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
            $writer->writeObjectValue(null, $this->getDefinitionsPostRequestBodyDefinitionMember7ConfigOptionsColorMember1());
        }
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember7_config_options_colorMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1
     * @param DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1|null $value Value to set for the definitionsPostRequestBody_definitionMember7_config_options_colorMember1 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember7ConfigOptionsColorMember1(?DefinitionsPostRequestBody_definitionMember7_config_options_colorMember1 $value): void {
        $this->definitionsPostRequestBody_definitionMember7_config_options_colorMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
