<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsBoolean_rulesMember1, CustomFieldDefinitionConfigFieldsBoolean_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsBoolean_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsBoolean_rulesMember1|null $customFieldDefinitionConfigFieldsBoolean_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsBoolean_rulesMember1 $customFieldDefinitionConfigFieldsBoolean_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsBoolean_rulesMember2|null $customFieldDefinitionConfigFieldsBoolean_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsBoolean_rulesMember2 $customFieldDefinitionConfigFieldsBoolean_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsBoolean_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsBoolean_rules {
        $result = new CustomFieldDefinitionConfigFieldsBoolean_rules();
        $result->setCustomFieldDefinitionConfigFieldsBooleanRulesMember1(new CustomFieldDefinitionConfigFieldsBoolean_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsBooleanRulesMember2(new CustomFieldDefinitionConfigFieldsBoolean_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsBoolean_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsBoolean_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsBooleanRulesMember1(): ?CustomFieldDefinitionConfigFieldsBoolean_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsBoolean_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsBoolean_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsBoolean_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsBooleanRulesMember2(): ?CustomFieldDefinitionConfigFieldsBoolean_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsBoolean_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsBooleanRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsBooleanRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsBooleanRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsBooleanRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsBooleanRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsBooleanRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsBoolean_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsBoolean_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsBoolean_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsBooleanRulesMember1(?CustomFieldDefinitionConfigFieldsBoolean_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsBoolean_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsBoolean_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsBoolean_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsBoolean_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsBooleanRulesMember2(?CustomFieldDefinitionConfigFieldsBoolean_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsBoolean_rulesMember2 = $value;
    }

}
