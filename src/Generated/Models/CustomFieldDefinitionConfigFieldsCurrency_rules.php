<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsCurrency_rulesMember1, CustomFieldDefinitionConfigFieldsCurrency_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsCurrency_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsCurrency_rulesMember1|null $customFieldDefinitionConfigFieldsCurrency_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsCurrency_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsCurrency_rulesMember1 $customFieldDefinitionConfigFieldsCurrency_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsCurrency_rulesMember2|null $customFieldDefinitionConfigFieldsCurrency_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsCurrency_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsCurrency_rulesMember2 $customFieldDefinitionConfigFieldsCurrency_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsCurrency_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsCurrency_rules {
        $result = new CustomFieldDefinitionConfigFieldsCurrency_rules();
        $result->setCustomFieldDefinitionConfigFieldsCurrencyRulesMember1(new CustomFieldDefinitionConfigFieldsCurrency_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsCurrencyRulesMember2(new CustomFieldDefinitionConfigFieldsCurrency_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsCurrency_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsCurrency_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsCurrency_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsCurrencyRulesMember1(): ?CustomFieldDefinitionConfigFieldsCurrency_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsCurrency_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsCurrency_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsCurrency_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsCurrency_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsCurrencyRulesMember2(): ?CustomFieldDefinitionConfigFieldsCurrency_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsCurrency_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsCurrencyRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsCurrencyRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsCurrencyRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsCurrencyRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsCurrencyRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsCurrencyRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsCurrency_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsCurrency_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsCurrency_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsCurrency_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsCurrencyRulesMember1(?CustomFieldDefinitionConfigFieldsCurrency_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsCurrency_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsCurrency_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsCurrency_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsCurrency_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsCurrency_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsCurrencyRulesMember2(?CustomFieldDefinitionConfigFieldsCurrency_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsCurrency_rulesMember2 = $value;
    }

}
