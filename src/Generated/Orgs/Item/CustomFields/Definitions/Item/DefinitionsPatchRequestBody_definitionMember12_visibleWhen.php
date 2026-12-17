<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1, DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2
*/
class DefinitionsPatchRequestBody_definitionMember12_visibleWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1|null $definitionsPatchRequestBody_definitionMember12_visibleWhenMember1 Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1
    */
    private ?DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1 $definitionsPatchRequestBody_definitionMember12_visibleWhenMember1 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2|null $definitionsPatchRequestBody_definitionMember12_visibleWhenMember2 Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2
    */
    private ?DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2 $definitionsPatchRequestBody_definitionMember12_visibleWhenMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember12_visibleWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember12_visibleWhen {
        $result = new DefinitionsPatchRequestBody_definitionMember12_visibleWhen();
        $result->setDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember1(new DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1());
        $result->setDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember2(new DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2());
        return $result;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1
     * @return DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember1(): ?DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1 {
        return $this->definitionsPatchRequestBody_definitionMember12_visibleWhenMember1;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2
     * @return DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember2(): ?DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2 {
        return $this->definitionsPatchRequestBody_definitionMember12_visibleWhenMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember1() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember2());
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1
     * @param DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember1(?DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember1 $value): void {
        $this->definitionsPatchRequestBody_definitionMember12_visibleWhenMember1 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2
     * @param DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember12VisibleWhenMember2(?DefinitionsPatchRequestBody_definitionMember12_visibleWhenMember2 $value): void {
        $this->definitionsPatchRequestBody_definitionMember12_visibleWhenMember2 = $value;
    }

}
