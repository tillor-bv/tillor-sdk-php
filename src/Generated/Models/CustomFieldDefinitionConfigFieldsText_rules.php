<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsText_rulesMember1, CustomFieldDefinitionConfigFieldsText_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsText_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsText_rulesMember1|null $customFieldDefinitionConfigFieldsText_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsText_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsText_rulesMember1 $customFieldDefinitionConfigFieldsText_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsText_rulesMember2|null $customFieldDefinitionConfigFieldsText_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsText_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsText_rulesMember2 $customFieldDefinitionConfigFieldsText_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsText_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsText_rules {
        $result = new CustomFieldDefinitionConfigFieldsText_rules();
        $result->setCustomFieldDefinitionConfigFieldsTextRulesMember1(new CustomFieldDefinitionConfigFieldsText_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsTextRulesMember2(new CustomFieldDefinitionConfigFieldsText_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsText_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsText_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsText_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsTextRulesMember1(): ?CustomFieldDefinitionConfigFieldsText_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsText_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsText_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsText_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsText_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsTextRulesMember2(): ?CustomFieldDefinitionConfigFieldsText_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsText_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsTextRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsTextRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsTextRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsTextRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsTextRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsTextRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsText_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsText_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsText_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsText_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsTextRulesMember1(?CustomFieldDefinitionConfigFieldsText_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsText_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsText_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsText_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsText_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsText_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsTextRulesMember2(?CustomFieldDefinitionConfigFieldsText_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsText_rulesMember2 = $value;
    }

}
