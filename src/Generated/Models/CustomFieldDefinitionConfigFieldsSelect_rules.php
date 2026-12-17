<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsSelect_rulesMember1, CustomFieldDefinitionConfigFieldsSelect_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsSelect_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsSelect_rulesMember1|null $customFieldDefinitionConfigFieldsSelect_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsSelect_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsSelect_rulesMember1 $customFieldDefinitionConfigFieldsSelect_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsSelect_rulesMember2|null $customFieldDefinitionConfigFieldsSelect_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsSelect_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsSelect_rulesMember2 $customFieldDefinitionConfigFieldsSelect_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsSelect_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsSelect_rules {
        $result = new CustomFieldDefinitionConfigFieldsSelect_rules();
        $result->setCustomFieldDefinitionConfigFieldsSelectRulesMember1(new CustomFieldDefinitionConfigFieldsSelect_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsSelectRulesMember2(new CustomFieldDefinitionConfigFieldsSelect_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsSelect_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsSelect_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsSelect_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsSelectRulesMember1(): ?CustomFieldDefinitionConfigFieldsSelect_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsSelect_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsSelect_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsSelect_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsSelect_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsSelectRulesMember2(): ?CustomFieldDefinitionConfigFieldsSelect_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsSelect_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsSelectRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsSelectRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsSelectRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsSelectRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsSelectRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsSelectRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsSelect_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsSelect_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsSelect_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsSelect_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsSelectRulesMember1(?CustomFieldDefinitionConfigFieldsSelect_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsSelect_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsSelect_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsSelect_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsSelect_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsSelect_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsSelectRulesMember2(?CustomFieldDefinitionConfigFieldsSelect_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsSelect_rulesMember2 = $value;
    }

}
