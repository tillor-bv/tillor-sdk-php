<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1, CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1|null $customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1 $customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2|null $customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2 $customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rules {
        $result = new CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rules();
        $result->setCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember1(new CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember2(new CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember1(): ?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember2(): ?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember1(?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsRulesMember2(?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_rulesMember2 = $value;
    }

}
