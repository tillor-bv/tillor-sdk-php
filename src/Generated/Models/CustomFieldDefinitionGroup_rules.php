<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionGroup_rulesMember1, CustomFieldDefinitionGroup_rulesMember2
*/
class CustomFieldDefinitionGroup_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionGroup_rulesMember1|null $customFieldDefinitionGroup_rulesMember1 Composed type representation for type CustomFieldDefinitionGroup_rulesMember1
    */
    private ?CustomFieldDefinitionGroup_rulesMember1 $customFieldDefinitionGroup_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionGroup_rulesMember2|null $customFieldDefinitionGroup_rulesMember2 Composed type representation for type CustomFieldDefinitionGroup_rulesMember2
    */
    private ?CustomFieldDefinitionGroup_rulesMember2 $customFieldDefinitionGroup_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionGroup_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionGroup_rules {
        $result = new CustomFieldDefinitionGroup_rules();
        $result->setCustomFieldDefinitionGroupRulesMember1(new CustomFieldDefinitionGroup_rulesMember1());
        $result->setCustomFieldDefinitionGroupRulesMember2(new CustomFieldDefinitionGroup_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionGroup_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionGroup_rulesMember1
     * @return CustomFieldDefinitionGroup_rulesMember1|null
    */
    public function getCustomFieldDefinitionGroupRulesMember1(): ?CustomFieldDefinitionGroup_rulesMember1 {
        return $this->customFieldDefinitionGroup_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionGroup_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionGroup_rulesMember2
     * @return CustomFieldDefinitionGroup_rulesMember2|null
    */
    public function getCustomFieldDefinitionGroupRulesMember2(): ?CustomFieldDefinitionGroup_rulesMember2 {
        return $this->customFieldDefinitionGroup_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionGroupRulesMember1() !== null || $this->getCustomFieldDefinitionGroupRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionGroupRulesMember1(), $this->getCustomFieldDefinitionGroupRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionGroupRulesMember1(), $this->getCustomFieldDefinitionGroupRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionGroup_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionGroup_rulesMember1
     * @param CustomFieldDefinitionGroup_rulesMember1|null $value Value to set for the CustomFieldDefinitionGroup_rulesMember1 property.
    */
    public function setCustomFieldDefinitionGroupRulesMember1(?CustomFieldDefinitionGroup_rulesMember1 $value): void {
        $this->customFieldDefinitionGroup_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionGroup_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionGroup_rulesMember2
     * @param CustomFieldDefinitionGroup_rulesMember2|null $value Value to set for the CustomFieldDefinitionGroup_rulesMember2 property.
    */
    public function setCustomFieldDefinitionGroupRulesMember2(?CustomFieldDefinitionGroup_rulesMember2 $value): void {
        $this->customFieldDefinitionGroup_rulesMember2 = $value;
    }

}
