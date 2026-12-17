<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionMultiSelect_rulesMember1, CustomFieldDefinitionMultiSelect_rulesMember2
*/
class CustomFieldDefinitionMultiSelect_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionMultiSelect_rulesMember1|null $customFieldDefinitionMultiSelect_rulesMember1 Composed type representation for type CustomFieldDefinitionMultiSelect_rulesMember1
    */
    private ?CustomFieldDefinitionMultiSelect_rulesMember1 $customFieldDefinitionMultiSelect_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionMultiSelect_rulesMember2|null $customFieldDefinitionMultiSelect_rulesMember2 Composed type representation for type CustomFieldDefinitionMultiSelect_rulesMember2
    */
    private ?CustomFieldDefinitionMultiSelect_rulesMember2 $customFieldDefinitionMultiSelect_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionMultiSelect_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionMultiSelect_rules {
        $result = new CustomFieldDefinitionMultiSelect_rules();
        $result->setCustomFieldDefinitionMultiSelectRulesMember1(new CustomFieldDefinitionMultiSelect_rulesMember1());
        $result->setCustomFieldDefinitionMultiSelectRulesMember2(new CustomFieldDefinitionMultiSelect_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionMultiSelect_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionMultiSelect_rulesMember1
     * @return CustomFieldDefinitionMultiSelect_rulesMember1|null
    */
    public function getCustomFieldDefinitionMultiSelectRulesMember1(): ?CustomFieldDefinitionMultiSelect_rulesMember1 {
        return $this->customFieldDefinitionMultiSelect_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionMultiSelect_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionMultiSelect_rulesMember2
     * @return CustomFieldDefinitionMultiSelect_rulesMember2|null
    */
    public function getCustomFieldDefinitionMultiSelectRulesMember2(): ?CustomFieldDefinitionMultiSelect_rulesMember2 {
        return $this->customFieldDefinitionMultiSelect_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionMultiSelectRulesMember1() !== null || $this->getCustomFieldDefinitionMultiSelectRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionMultiSelectRulesMember1(), $this->getCustomFieldDefinitionMultiSelectRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionMultiSelectRulesMember1(), $this->getCustomFieldDefinitionMultiSelectRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionMultiSelect_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionMultiSelect_rulesMember1
     * @param CustomFieldDefinitionMultiSelect_rulesMember1|null $value Value to set for the CustomFieldDefinitionMultiSelect_rulesMember1 property.
    */
    public function setCustomFieldDefinitionMultiSelectRulesMember1(?CustomFieldDefinitionMultiSelect_rulesMember1 $value): void {
        $this->customFieldDefinitionMultiSelect_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionMultiSelect_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionMultiSelect_rulesMember2
     * @param CustomFieldDefinitionMultiSelect_rulesMember2|null $value Value to set for the CustomFieldDefinitionMultiSelect_rulesMember2 property.
    */
    public function setCustomFieldDefinitionMultiSelectRulesMember2(?CustomFieldDefinitionMultiSelect_rulesMember2 $value): void {
        $this->customFieldDefinitionMultiSelect_rulesMember2 = $value;
    }

}
