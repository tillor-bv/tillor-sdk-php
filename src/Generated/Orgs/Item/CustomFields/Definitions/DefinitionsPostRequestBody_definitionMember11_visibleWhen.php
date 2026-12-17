<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1, DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2
*/
class DefinitionsPostRequestBody_definitionMember11_visibleWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1|null $definitionsPostRequestBody_definitionMember11_visibleWhenMember1 Composed type representation for type DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1
    */
    private ?DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1 $definitionsPostRequestBody_definitionMember11_visibleWhenMember1 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2|null $definitionsPostRequestBody_definitionMember11_visibleWhenMember2 Composed type representation for type DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2
    */
    private ?DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2 $definitionsPostRequestBody_definitionMember11_visibleWhenMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPostRequestBody_definitionMember11_visibleWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPostRequestBody_definitionMember11_visibleWhen {
        $result = new DefinitionsPostRequestBody_definitionMember11_visibleWhen();
        $result->setDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember1(new DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1());
        $result->setDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember2(new DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2());
        return $result;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember11_visibleWhenMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1
     * @return DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember1(): ?DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1 {
        return $this->definitionsPostRequestBody_definitionMember11_visibleWhenMember1;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember11_visibleWhenMember2 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2
     * @return DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember2(): ?DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2 {
        return $this->definitionsPostRequestBody_definitionMember11_visibleWhenMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember1() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember1(), $this->getDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember1(), $this->getDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember2());
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember11_visibleWhenMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1
     * @param DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1|null $value Value to set for the definitionsPostRequestBody_definitionMember11_visibleWhenMember1 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember1(?DefinitionsPostRequestBody_definitionMember11_visibleWhenMember1 $value): void {
        $this->definitionsPostRequestBody_definitionMember11_visibleWhenMember1 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember11_visibleWhenMember2 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2
     * @param DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2|null $value Value to set for the definitionsPostRequestBody_definitionMember11_visibleWhenMember2 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember11VisibleWhenMember2(?DefinitionsPostRequestBody_definitionMember11_visibleWhenMember2 $value): void {
        $this->definitionsPostRequestBody_definitionMember11_visibleWhenMember2 = $value;
    }

}
