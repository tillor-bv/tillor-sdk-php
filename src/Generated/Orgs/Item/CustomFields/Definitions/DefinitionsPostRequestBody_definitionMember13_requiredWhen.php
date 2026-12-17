<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1, DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2
*/
class DefinitionsPostRequestBody_definitionMember13_requiredWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1|null $definitionsPostRequestBody_definitionMember13_requiredWhenMember1 Composed type representation for type DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1
    */
    private ?DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1 $definitionsPostRequestBody_definitionMember13_requiredWhenMember1 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2|null $definitionsPostRequestBody_definitionMember13_requiredWhenMember2 Composed type representation for type DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2
    */
    private ?DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2 $definitionsPostRequestBody_definitionMember13_requiredWhenMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPostRequestBody_definitionMember13_requiredWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPostRequestBody_definitionMember13_requiredWhen {
        $result = new DefinitionsPostRequestBody_definitionMember13_requiredWhen();
        $result->setDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember1(new DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1());
        $result->setDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember2(new DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2());
        return $result;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember13_requiredWhenMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1
     * @return DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember1(): ?DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1 {
        return $this->definitionsPostRequestBody_definitionMember13_requiredWhenMember1;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember13_requiredWhenMember2 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2
     * @return DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember2(): ?DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2 {
        return $this->definitionsPostRequestBody_definitionMember13_requiredWhenMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember1() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember1(), $this->getDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember1(), $this->getDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember2());
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember13_requiredWhenMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1
     * @param DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1|null $value Value to set for the definitionsPostRequestBody_definitionMember13_requiredWhenMember1 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember1(?DefinitionsPostRequestBody_definitionMember13_requiredWhenMember1 $value): void {
        $this->definitionsPostRequestBody_definitionMember13_requiredWhenMember1 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember13_requiredWhenMember2 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2
     * @param DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2|null $value Value to set for the definitionsPostRequestBody_definitionMember13_requiredWhenMember2 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember13RequiredWhenMember2(?DefinitionsPostRequestBody_definitionMember13_requiredWhenMember2 $value): void {
        $this->definitionsPostRequestBody_definitionMember13_requiredWhenMember2 = $value;
    }

}
