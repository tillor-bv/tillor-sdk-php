<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1, CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1|null $customFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1 $customFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2|null $customFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2 $customFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rules {
        $result = new CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rules();
        $result->setCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember1(new CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember2(new CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember1(): ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember2(): ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember1(?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFieldsRulesMember2(?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rulesMember2 = $value;
    }

}
