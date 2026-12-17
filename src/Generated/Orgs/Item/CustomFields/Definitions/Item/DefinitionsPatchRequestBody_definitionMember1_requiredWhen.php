<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1, DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2
*/
class DefinitionsPatchRequestBody_definitionMember1_requiredWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1|null $definitionsPatchRequestBody_definitionMember1_requiredWhenMember1 Composed type representation for type DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1
    */
    private ?DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1 $definitionsPatchRequestBody_definitionMember1_requiredWhenMember1 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2|null $definitionsPatchRequestBody_definitionMember1_requiredWhenMember2 Composed type representation for type DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2
    */
    private ?DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2 $definitionsPatchRequestBody_definitionMember1_requiredWhenMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember1_requiredWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember1_requiredWhen {
        $result = new DefinitionsPatchRequestBody_definitionMember1_requiredWhen();
        $result->setDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember1(new DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1());
        $result->setDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember2(new DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2());
        return $result;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1
     * @return DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember1(): ?DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1 {
        return $this->definitionsPatchRequestBody_definitionMember1_requiredWhenMember1;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2
     * @return DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember2(): ?DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2 {
        return $this->definitionsPatchRequestBody_definitionMember1_requiredWhenMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember1() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember2());
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1
     * @param DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember1(?DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember1 $value): void {
        $this->definitionsPatchRequestBody_definitionMember1_requiredWhenMember1 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2
     * @param DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember1RequiredWhenMember2(?DefinitionsPatchRequestBody_definitionMember1_requiredWhenMember2 $value): void {
        $this->definitionsPatchRequestBody_definitionMember1_requiredWhenMember2 = $value;
    }

}
