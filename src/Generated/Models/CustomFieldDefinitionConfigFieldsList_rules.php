<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsList_rulesMember1, CustomFieldDefinitionConfigFieldsList_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsList_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsList_rulesMember1|null $customFieldDefinitionConfigFieldsList_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsList_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsList_rulesMember1 $customFieldDefinitionConfigFieldsList_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsList_rulesMember2|null $customFieldDefinitionConfigFieldsList_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsList_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsList_rulesMember2 $customFieldDefinitionConfigFieldsList_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsList_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsList_rules {
        $result = new CustomFieldDefinitionConfigFieldsList_rules();
        $result->setCustomFieldDefinitionConfigFieldsListRulesMember1(new CustomFieldDefinitionConfigFieldsList_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsListRulesMember2(new CustomFieldDefinitionConfigFieldsList_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsList_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsList_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsList_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsListRulesMember1(): ?CustomFieldDefinitionConfigFieldsList_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsList_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsList_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsList_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsList_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsListRulesMember2(): ?CustomFieldDefinitionConfigFieldsList_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsList_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsListRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsListRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsListRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsListRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsListRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsListRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsList_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsList_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsList_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsList_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsListRulesMember1(?CustomFieldDefinitionConfigFieldsList_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsList_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsList_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsList_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsList_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsList_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsListRulesMember2(?CustomFieldDefinitionConfigFieldsList_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsList_rulesMember2 = $value;
    }

}
