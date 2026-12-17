<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPatchRequestBody_definitionMember9_rulesMember1, DefinitionsPatchRequestBody_definitionMember9_rulesMember2
*/
class DefinitionsPatchRequestBody_definitionMember9_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPatchRequestBody_definitionMember9_rulesMember1|null $definitionsPatchRequestBody_definitionMember9_rulesMember1 Composed type representation for type DefinitionsPatchRequestBody_definitionMember9_rulesMember1
    */
    private ?DefinitionsPatchRequestBody_definitionMember9_rulesMember1 $definitionsPatchRequestBody_definitionMember9_rulesMember1 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember9_rulesMember2|null $definitionsPatchRequestBody_definitionMember9_rulesMember2 Composed type representation for type DefinitionsPatchRequestBody_definitionMember9_rulesMember2
    */
    private ?DefinitionsPatchRequestBody_definitionMember9_rulesMember2 $definitionsPatchRequestBody_definitionMember9_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember9_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember9_rules {
        $result = new DefinitionsPatchRequestBody_definitionMember9_rules();
        $result->setDefinitionsPatchRequestBodyDefinitionMember9RulesMember1(new DefinitionsPatchRequestBody_definitionMember9_rulesMember1());
        $result->setDefinitionsPatchRequestBodyDefinitionMember9RulesMember2(new DefinitionsPatchRequestBody_definitionMember9_rulesMember2());
        return $result;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember9_rulesMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember9_rulesMember1
     * @return DefinitionsPatchRequestBody_definitionMember9_rulesMember1|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember9RulesMember1(): ?DefinitionsPatchRequestBody_definitionMember9_rulesMember1 {
        return $this->definitionsPatchRequestBody_definitionMember9_rulesMember1;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember9_rulesMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember9_rulesMember2
     * @return DefinitionsPatchRequestBody_definitionMember9_rulesMember2|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember9RulesMember2(): ?DefinitionsPatchRequestBody_definitionMember9_rulesMember2 {
        return $this->definitionsPatchRequestBody_definitionMember9_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPatchRequestBodyDefinitionMember9RulesMember1() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember9RulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPatchRequestBodyDefinitionMember9RulesMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember9RulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPatchRequestBodyDefinitionMember9RulesMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember9RulesMember2());
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember9_rulesMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember9_rulesMember1
     * @param DefinitionsPatchRequestBody_definitionMember9_rulesMember1|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember9_rulesMember1 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember9RulesMember1(?DefinitionsPatchRequestBody_definitionMember9_rulesMember1 $value): void {
        $this->definitionsPatchRequestBody_definitionMember9_rulesMember1 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember9_rulesMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember9_rulesMember2
     * @param DefinitionsPatchRequestBody_definitionMember9_rulesMember2|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember9_rulesMember2 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember9RulesMember2(?DefinitionsPatchRequestBody_definitionMember9_rulesMember2 $value): void {
        $this->definitionsPatchRequestBody_definitionMember9_rulesMember2 = $value;
    }

}
