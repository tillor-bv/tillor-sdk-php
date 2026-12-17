<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsLongText_rulesMember1, CustomFieldDefinitionConfigFieldsLongText_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsLongText_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsLongText_rulesMember1|null $customFieldDefinitionConfigFieldsLongText_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsLongText_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsLongText_rulesMember1 $customFieldDefinitionConfigFieldsLongText_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsLongText_rulesMember2|null $customFieldDefinitionConfigFieldsLongText_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsLongText_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsLongText_rulesMember2 $customFieldDefinitionConfigFieldsLongText_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsLongText_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsLongText_rules {
        $result = new CustomFieldDefinitionConfigFieldsLongText_rules();
        $result->setCustomFieldDefinitionConfigFieldsLongTextRulesMember1(new CustomFieldDefinitionConfigFieldsLongText_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsLongTextRulesMember2(new CustomFieldDefinitionConfigFieldsLongText_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsLongText_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsLongText_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsLongText_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsLongTextRulesMember1(): ?CustomFieldDefinitionConfigFieldsLongText_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsLongText_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsLongText_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsLongText_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsLongText_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsLongTextRulesMember2(): ?CustomFieldDefinitionConfigFieldsLongText_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsLongText_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsLongTextRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsLongTextRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsLongTextRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsLongTextRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsLongTextRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsLongTextRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsLongText_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsLongText_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsLongText_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsLongText_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsLongTextRulesMember1(?CustomFieldDefinitionConfigFieldsLongText_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsLongText_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsLongText_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsLongText_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsLongText_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsLongText_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsLongTextRulesMember2(?CustomFieldDefinitionConfigFieldsLongText_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsLongText_rulesMember2 = $value;
    }

}
