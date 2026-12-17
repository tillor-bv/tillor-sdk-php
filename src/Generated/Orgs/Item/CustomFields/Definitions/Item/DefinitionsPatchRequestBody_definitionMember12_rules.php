<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPatchRequestBody_definitionMember12_rulesMember1, DefinitionsPatchRequestBody_definitionMember12_rulesMember2
*/
class DefinitionsPatchRequestBody_definitionMember12_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPatchRequestBody_definitionMember12_rulesMember1|null $definitionsPatchRequestBody_definitionMember12_rulesMember1 Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_rulesMember1
    */
    private ?DefinitionsPatchRequestBody_definitionMember12_rulesMember1 $definitionsPatchRequestBody_definitionMember12_rulesMember1 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember12_rulesMember2|null $definitionsPatchRequestBody_definitionMember12_rulesMember2 Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_rulesMember2
    */
    private ?DefinitionsPatchRequestBody_definitionMember12_rulesMember2 $definitionsPatchRequestBody_definitionMember12_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember12_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember12_rules {
        $result = new DefinitionsPatchRequestBody_definitionMember12_rules();
        $result->setDefinitionsPatchRequestBodyDefinitionMember12RulesMember1(new DefinitionsPatchRequestBody_definitionMember12_rulesMember1());
        $result->setDefinitionsPatchRequestBodyDefinitionMember12RulesMember2(new DefinitionsPatchRequestBody_definitionMember12_rulesMember2());
        return $result;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember12_rulesMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_rulesMember1
     * @return DefinitionsPatchRequestBody_definitionMember12_rulesMember1|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember12RulesMember1(): ?DefinitionsPatchRequestBody_definitionMember12_rulesMember1 {
        return $this->definitionsPatchRequestBody_definitionMember12_rulesMember1;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember12_rulesMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_rulesMember2
     * @return DefinitionsPatchRequestBody_definitionMember12_rulesMember2|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember12RulesMember2(): ?DefinitionsPatchRequestBody_definitionMember12_rulesMember2 {
        return $this->definitionsPatchRequestBody_definitionMember12_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPatchRequestBodyDefinitionMember12RulesMember1() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember12RulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPatchRequestBodyDefinitionMember12RulesMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember12RulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPatchRequestBodyDefinitionMember12RulesMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember12RulesMember2());
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember12_rulesMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_rulesMember1
     * @param DefinitionsPatchRequestBody_definitionMember12_rulesMember1|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember12_rulesMember1 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember12RulesMember1(?DefinitionsPatchRequestBody_definitionMember12_rulesMember1 $value): void {
        $this->definitionsPatchRequestBody_definitionMember12_rulesMember1 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember12_rulesMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember12_rulesMember2
     * @param DefinitionsPatchRequestBody_definitionMember12_rulesMember2|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember12_rulesMember2 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember12RulesMember2(?DefinitionsPatchRequestBody_definitionMember12_rulesMember2 $value): void {
        $this->definitionsPatchRequestBody_definitionMember12_rulesMember2 = $value;
    }

}
