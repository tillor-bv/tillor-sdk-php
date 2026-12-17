<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsNumber_rulesMember1, CustomFieldDefinitionConfigFieldsNumber_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsNumber_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsNumber_rulesMember1|null $customFieldDefinitionConfigFieldsNumber_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsNumber_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsNumber_rulesMember1 $customFieldDefinitionConfigFieldsNumber_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsNumber_rulesMember2|null $customFieldDefinitionConfigFieldsNumber_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsNumber_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsNumber_rulesMember2 $customFieldDefinitionConfigFieldsNumber_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsNumber_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsNumber_rules {
        $result = new CustomFieldDefinitionConfigFieldsNumber_rules();
        $result->setCustomFieldDefinitionConfigFieldsNumberRulesMember1(new CustomFieldDefinitionConfigFieldsNumber_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsNumberRulesMember2(new CustomFieldDefinitionConfigFieldsNumber_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsNumber_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsNumber_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsNumber_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsNumberRulesMember1(): ?CustomFieldDefinitionConfigFieldsNumber_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsNumber_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsNumber_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsNumber_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsNumber_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsNumberRulesMember2(): ?CustomFieldDefinitionConfigFieldsNumber_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsNumber_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsNumberRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsNumberRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsNumberRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsNumberRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsNumberRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsNumberRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsNumber_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsNumber_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsNumber_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsNumber_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsNumberRulesMember1(?CustomFieldDefinitionConfigFieldsNumber_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsNumber_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsNumber_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsNumber_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsNumber_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsNumber_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsNumberRulesMember2(?CustomFieldDefinitionConfigFieldsNumber_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsNumber_rulesMember2 = $value;
    }

}
