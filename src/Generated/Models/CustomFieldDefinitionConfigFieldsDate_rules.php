<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsDate_rulesMember1, CustomFieldDefinitionConfigFieldsDate_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsDate_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsDate_rulesMember1|null $customFieldDefinitionConfigFieldsDate_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsDate_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsDate_rulesMember1 $customFieldDefinitionConfigFieldsDate_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsDate_rulesMember2|null $customFieldDefinitionConfigFieldsDate_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsDate_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsDate_rulesMember2 $customFieldDefinitionConfigFieldsDate_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsDate_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsDate_rules {
        $result = new CustomFieldDefinitionConfigFieldsDate_rules();
        $result->setCustomFieldDefinitionConfigFieldsDateRulesMember1(new CustomFieldDefinitionConfigFieldsDate_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsDateRulesMember2(new CustomFieldDefinitionConfigFieldsDate_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsDate_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsDate_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsDate_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsDateRulesMember1(): ?CustomFieldDefinitionConfigFieldsDate_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsDate_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsDate_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsDate_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsDate_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsDateRulesMember2(): ?CustomFieldDefinitionConfigFieldsDate_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsDate_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsDateRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsDateRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsDateRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsDateRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsDateRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsDateRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsDate_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsDate_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsDate_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsDate_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsDateRulesMember1(?CustomFieldDefinitionConfigFieldsDate_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsDate_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsDate_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsDate_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsDate_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsDate_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsDateRulesMember2(?CustomFieldDefinitionConfigFieldsDate_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsDate_rulesMember2 = $value;
    }

}
