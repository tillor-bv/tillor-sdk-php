<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes DefinitionsPatchRequestBody_definitionMember10_rulesMember1, DefinitionsPatchRequestBody_definitionMember10_rulesMember2
*/
class DefinitionsPatchRequestBody_definitionMember10_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DefinitionsPatchRequestBody_definitionMember10_rulesMember1|null $definitionsPatchRequestBody_definitionMember10_rulesMember1 Composed type representation for type DefinitionsPatchRequestBody_definitionMember10_rulesMember1
    */
    private ?DefinitionsPatchRequestBody_definitionMember10_rulesMember1 $definitionsPatchRequestBody_definitionMember10_rulesMember1 = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember10_rulesMember2|null $definitionsPatchRequestBody_definitionMember10_rulesMember2 Composed type representation for type DefinitionsPatchRequestBody_definitionMember10_rulesMember2
    */
    private ?DefinitionsPatchRequestBody_definitionMember10_rulesMember2 $definitionsPatchRequestBody_definitionMember10_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember10_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember10_rules {
        $result = new DefinitionsPatchRequestBody_definitionMember10_rules();
        $result->setDefinitionsPatchRequestBodyDefinitionMember10RulesMember1(new DefinitionsPatchRequestBody_definitionMember10_rulesMember1());
        $result->setDefinitionsPatchRequestBodyDefinitionMember10RulesMember2(new DefinitionsPatchRequestBody_definitionMember10_rulesMember2());
        return $result;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember10_rulesMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember10_rulesMember1
     * @return DefinitionsPatchRequestBody_definitionMember10_rulesMember1|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember10RulesMember1(): ?DefinitionsPatchRequestBody_definitionMember10_rulesMember1 {
        return $this->definitionsPatchRequestBody_definitionMember10_rulesMember1;
    }

    /**
     * Gets the DefinitionsPatchRequestBody_definitionMember10_rulesMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember10_rulesMember2
     * @return DefinitionsPatchRequestBody_definitionMember10_rulesMember2|null
    */
    public function getDefinitionsPatchRequestBodyDefinitionMember10RulesMember2(): ?DefinitionsPatchRequestBody_definitionMember10_rulesMember2 {
        return $this->definitionsPatchRequestBody_definitionMember10_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getDefinitionsPatchRequestBodyDefinitionMember10RulesMember1() !== null || $this->getDefinitionsPatchRequestBodyDefinitionMember10RulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getDefinitionsPatchRequestBodyDefinitionMember10RulesMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember10RulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getDefinitionsPatchRequestBodyDefinitionMember10RulesMember1(), $this->getDefinitionsPatchRequestBodyDefinitionMember10RulesMember2());
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember10_rulesMember1 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember10_rulesMember1
     * @param DefinitionsPatchRequestBody_definitionMember10_rulesMember1|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember10_rulesMember1 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember10RulesMember1(?DefinitionsPatchRequestBody_definitionMember10_rulesMember1 $value): void {
        $this->definitionsPatchRequestBody_definitionMember10_rulesMember1 = $value;
    }

    /**
     * Sets the DefinitionsPatchRequestBody_definitionMember10_rulesMember2 property value. Composed type representation for type DefinitionsPatchRequestBody_definitionMember10_rulesMember2
     * @param DefinitionsPatchRequestBody_definitionMember10_rulesMember2|null $value Value to set for the DefinitionsPatchRequestBody_definitionMember10_rulesMember2 property.
    */
    public function setDefinitionsPatchRequestBodyDefinitionMember10RulesMember2(?DefinitionsPatchRequestBody_definitionMember10_rulesMember2 $value): void {
        $this->definitionsPatchRequestBody_definitionMember10_rulesMember2 = $value;
    }

}
