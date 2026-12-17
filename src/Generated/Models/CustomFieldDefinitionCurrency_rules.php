<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionCurrency_rulesMember1, CustomFieldDefinitionCurrency_rulesMember2
*/
class CustomFieldDefinitionCurrency_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionCurrency_rulesMember1|null $customFieldDefinitionCurrency_rulesMember1 Composed type representation for type CustomFieldDefinitionCurrency_rulesMember1
    */
    private ?CustomFieldDefinitionCurrency_rulesMember1 $customFieldDefinitionCurrency_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionCurrency_rulesMember2|null $customFieldDefinitionCurrency_rulesMember2 Composed type representation for type CustomFieldDefinitionCurrency_rulesMember2
    */
    private ?CustomFieldDefinitionCurrency_rulesMember2 $customFieldDefinitionCurrency_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionCurrency_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionCurrency_rules {
        $result = new CustomFieldDefinitionCurrency_rules();
        $result->setCustomFieldDefinitionCurrencyRulesMember1(new CustomFieldDefinitionCurrency_rulesMember1());
        $result->setCustomFieldDefinitionCurrencyRulesMember2(new CustomFieldDefinitionCurrency_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionCurrency_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionCurrency_rulesMember1
     * @return CustomFieldDefinitionCurrency_rulesMember1|null
    */
    public function getCustomFieldDefinitionCurrencyRulesMember1(): ?CustomFieldDefinitionCurrency_rulesMember1 {
        return $this->customFieldDefinitionCurrency_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionCurrency_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionCurrency_rulesMember2
     * @return CustomFieldDefinitionCurrency_rulesMember2|null
    */
    public function getCustomFieldDefinitionCurrencyRulesMember2(): ?CustomFieldDefinitionCurrency_rulesMember2 {
        return $this->customFieldDefinitionCurrency_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionCurrencyRulesMember1() !== null || $this->getCustomFieldDefinitionCurrencyRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionCurrencyRulesMember1(), $this->getCustomFieldDefinitionCurrencyRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionCurrencyRulesMember1(), $this->getCustomFieldDefinitionCurrencyRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionCurrency_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionCurrency_rulesMember1
     * @param CustomFieldDefinitionCurrency_rulesMember1|null $value Value to set for the CustomFieldDefinitionCurrency_rulesMember1 property.
    */
    public function setCustomFieldDefinitionCurrencyRulesMember1(?CustomFieldDefinitionCurrency_rulesMember1 $value): void {
        $this->customFieldDefinitionCurrency_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionCurrency_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionCurrency_rulesMember2
     * @param CustomFieldDefinitionCurrency_rulesMember2|null $value Value to set for the CustomFieldDefinitionCurrency_rulesMember2 property.
    */
    public function setCustomFieldDefinitionCurrencyRulesMember2(?CustomFieldDefinitionCurrency_rulesMember2 $value): void {
        $this->customFieldDefinitionCurrency_rulesMember2 = $value;
    }

}
