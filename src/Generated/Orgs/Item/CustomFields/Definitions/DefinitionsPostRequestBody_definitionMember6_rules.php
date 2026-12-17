<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPostRequestBody_definitionMember6_rulesMember1, DefinitionsPostRequestBody_definitionMember6_rulesMember2
*/
class DefinitionsPostRequestBody_definitionMember6_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPostRequestBody_definitionMember6_rulesMember1|null $definitionsPostRequestBody_definitionMember6_rulesMember1 Composed type representation for type DefinitionsPostRequestBody_definitionMember6_rulesMember1
    */
    private ?DefinitionsPostRequestBody_definitionMember6_rulesMember1 $definitionsPostRequestBody_definitionMember6_rulesMember1 = null;
    
    /**
     * @var DefinitionsPostRequestBody_definitionMember6_rulesMember2|null $definitionsPostRequestBody_definitionMember6_rulesMember2 Composed type representation for type DefinitionsPostRequestBody_definitionMember6_rulesMember2
    */
    private ?DefinitionsPostRequestBody_definitionMember6_rulesMember2 $definitionsPostRequestBody_definitionMember6_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPostRequestBody_definitionMember6_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPostRequestBody_definitionMember6_rules {
        $result = new DefinitionsPostRequestBody_definitionMember6_rules();
        $result->setDefinitionsPostRequestBodyDefinitionMember6RulesMember1(new DefinitionsPostRequestBody_definitionMember6_rulesMember1());
        $result->setDefinitionsPostRequestBodyDefinitionMember6RulesMember2(new DefinitionsPostRequestBody_definitionMember6_rulesMember2());
        return $result;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember6_rulesMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember6_rulesMember1
     * @return DefinitionsPostRequestBody_definitionMember6_rulesMember1|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember6RulesMember1(): ?DefinitionsPostRequestBody_definitionMember6_rulesMember1 {
        return $this->definitionsPostRequestBody_definitionMember6_rulesMember1;
    }

    /**
     * Gets the definitionsPostRequestBody_definitionMember6_rulesMember2 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember6_rulesMember2
     * @return DefinitionsPostRequestBody_definitionMember6_rulesMember2|null
    */
    public function getDefinitionsPostRequestBodyDefinitionMember6RulesMember2(): ?DefinitionsPostRequestBody_definitionMember6_rulesMember2 {
        return $this->definitionsPostRequestBody_definitionMember6_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPostRequestBodyDefinitionMember6RulesMember1() !== null || $this->getDefinitionsPostRequestBodyDefinitionMember6RulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPostRequestBodyDefinitionMember6RulesMember1(), $this->getDefinitionsPostRequestBodyDefinitionMember6RulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPostRequestBodyDefinitionMember6RulesMember1(), $this->getDefinitionsPostRequestBodyDefinitionMember6RulesMember2());
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember6_rulesMember1 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember6_rulesMember1
     * @param DefinitionsPostRequestBody_definitionMember6_rulesMember1|null $value Value to set for the definitionsPostRequestBody_definitionMember6_rulesMember1 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember6RulesMember1(?DefinitionsPostRequestBody_definitionMember6_rulesMember1 $value): void {
        $this->definitionsPostRequestBody_definitionMember6_rulesMember1 = $value;
    }

    /**
     * Sets the definitionsPostRequestBody_definitionMember6_rulesMember2 property value. Composed type representation for type DefinitionsPostRequestBody_definitionMember6_rulesMember2
     * @param DefinitionsPostRequestBody_definitionMember6_rulesMember2|null $value Value to set for the definitionsPostRequestBody_definitionMember6_rulesMember2 property.
    */
    public function setDefinitionsPostRequestBodyDefinitionMember6RulesMember2(?DefinitionsPostRequestBody_definitionMember6_rulesMember2 $value): void {
        $this->definitionsPostRequestBody_definitionMember6_rulesMember2 = $value;
    }

}
