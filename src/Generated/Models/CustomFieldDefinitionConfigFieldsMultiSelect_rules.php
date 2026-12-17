<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1, CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsMultiSelect_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1|null $customFieldDefinitionConfigFieldsMultiSelect_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1 $customFieldDefinitionConfigFieldsMultiSelect_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2|null $customFieldDefinitionConfigFieldsMultiSelect_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2 $customFieldDefinitionConfigFieldsMultiSelect_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsMultiSelect_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsMultiSelect_rules {
        $result = new CustomFieldDefinitionConfigFieldsMultiSelect_rules();
        $result->setCustomFieldDefinitionConfigFieldsMultiSelectRulesMember1(new CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsMultiSelectRulesMember2(new CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsMultiSelectRulesMember1(): ?CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsMultiSelect_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsMultiSelectRulesMember2(): ?CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsMultiSelect_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsMultiSelectRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsMultiSelectRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsMultiSelectRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsMultiSelectRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsMultiSelectRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsMultiSelectRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsMultiSelectRulesMember1(?CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsMultiSelect_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsMultiSelectRulesMember2(?CustomFieldDefinitionConfigFieldsMultiSelect_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsMultiSelect_rulesMember2 = $value;
    }

}
