<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionReference_rulesMember1, CustomFieldDefinitionReference_rulesMember2
*/
class CustomFieldDefinitionReference_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionReference_rulesMember1|null $customFieldDefinitionReference_rulesMember1 Composed type representation for type CustomFieldDefinitionReference_rulesMember1
    */
    private ?CustomFieldDefinitionReference_rulesMember1 $customFieldDefinitionReference_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionReference_rulesMember2|null $customFieldDefinitionReference_rulesMember2 Composed type representation for type CustomFieldDefinitionReference_rulesMember2
    */
    private ?CustomFieldDefinitionReference_rulesMember2 $customFieldDefinitionReference_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionReference_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionReference_rules {
        $result = new CustomFieldDefinitionReference_rules();
        $result->setCustomFieldDefinitionReferenceRulesMember1(new CustomFieldDefinitionReference_rulesMember1());
        $result->setCustomFieldDefinitionReferenceRulesMember2(new CustomFieldDefinitionReference_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionReference_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionReference_rulesMember1
     * @return CustomFieldDefinitionReference_rulesMember1|null
    */
    public function getCustomFieldDefinitionReferenceRulesMember1(): ?CustomFieldDefinitionReference_rulesMember1 {
        return $this->customFieldDefinitionReference_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionReference_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionReference_rulesMember2
     * @return CustomFieldDefinitionReference_rulesMember2|null
    */
    public function getCustomFieldDefinitionReferenceRulesMember2(): ?CustomFieldDefinitionReference_rulesMember2 {
        return $this->customFieldDefinitionReference_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionReferenceRulesMember1() !== null || $this->getCustomFieldDefinitionReferenceRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionReferenceRulesMember1(), $this->getCustomFieldDefinitionReferenceRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionReferenceRulesMember1(), $this->getCustomFieldDefinitionReferenceRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionReference_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionReference_rulesMember1
     * @param CustomFieldDefinitionReference_rulesMember1|null $value Value to set for the CustomFieldDefinitionReference_rulesMember1 property.
    */
    public function setCustomFieldDefinitionReferenceRulesMember1(?CustomFieldDefinitionReference_rulesMember1 $value): void {
        $this->customFieldDefinitionReference_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionReference_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionReference_rulesMember2
     * @param CustomFieldDefinitionReference_rulesMember2|null $value Value to set for the CustomFieldDefinitionReference_rulesMember2 property.
    */
    public function setCustomFieldDefinitionReferenceRulesMember2(?CustomFieldDefinitionReference_rulesMember2 $value): void {
        $this->customFieldDefinitionReference_rulesMember2 = $value;
    }

}
