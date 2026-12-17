<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsGroup_rulesMember1, CustomFieldDefinitionConfigFieldsGroup_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsGroup_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsGroup_rulesMember1|null $customFieldDefinitionConfigFieldsGroup_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsGroup_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsGroup_rulesMember1 $customFieldDefinitionConfigFieldsGroup_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsGroup_rulesMember2|null $customFieldDefinitionConfigFieldsGroup_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsGroup_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsGroup_rulesMember2 $customFieldDefinitionConfigFieldsGroup_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsGroup_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsGroup_rules {
        $result = new CustomFieldDefinitionConfigFieldsGroup_rules();
        $result->setCustomFieldDefinitionConfigFieldsGroupRulesMember1(new CustomFieldDefinitionConfigFieldsGroup_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsGroupRulesMember2(new CustomFieldDefinitionConfigFieldsGroup_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsGroup_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroup_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsGroup_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsGroupRulesMember1(): ?CustomFieldDefinitionConfigFieldsGroup_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsGroup_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsGroup_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroup_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsGroup_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsGroupRulesMember2(): ?CustomFieldDefinitionConfigFieldsGroup_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsGroup_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsGroupRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsGroupRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsGroupRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsGroupRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsGroupRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsGroupRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsGroup_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroup_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsGroup_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsGroup_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsGroupRulesMember1(?CustomFieldDefinitionConfigFieldsGroup_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsGroup_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsGroup_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroup_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsGroup_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsGroup_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsGroupRulesMember2(?CustomFieldDefinitionConfigFieldsGroup_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsGroup_rulesMember2 = $value;
    }

}
