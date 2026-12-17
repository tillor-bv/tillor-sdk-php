<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionBoolean_rulesMember1, CustomFieldDefinitionBoolean_rulesMember2
*/
class CustomFieldDefinitionBoolean_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionBoolean_rulesMember1|null $customFieldDefinitionBoolean_rulesMember1 Composed type representation for type CustomFieldDefinitionBoolean_rulesMember1
    */
    private ?CustomFieldDefinitionBoolean_rulesMember1 $customFieldDefinitionBoolean_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionBoolean_rulesMember2|null $customFieldDefinitionBoolean_rulesMember2 Composed type representation for type CustomFieldDefinitionBoolean_rulesMember2
    */
    private ?CustomFieldDefinitionBoolean_rulesMember2 $customFieldDefinitionBoolean_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionBoolean_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionBoolean_rules {
        $result = new CustomFieldDefinitionBoolean_rules();
        $result->setCustomFieldDefinitionBooleanRulesMember1(new CustomFieldDefinitionBoolean_rulesMember1());
        $result->setCustomFieldDefinitionBooleanRulesMember2(new CustomFieldDefinitionBoolean_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionBoolean_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionBoolean_rulesMember1
     * @return CustomFieldDefinitionBoolean_rulesMember1|null
    */
    public function getCustomFieldDefinitionBooleanRulesMember1(): ?CustomFieldDefinitionBoolean_rulesMember1 {
        return $this->customFieldDefinitionBoolean_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionBoolean_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionBoolean_rulesMember2
     * @return CustomFieldDefinitionBoolean_rulesMember2|null
    */
    public function getCustomFieldDefinitionBooleanRulesMember2(): ?CustomFieldDefinitionBoolean_rulesMember2 {
        return $this->customFieldDefinitionBoolean_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionBooleanRulesMember1() !== null || $this->getCustomFieldDefinitionBooleanRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionBooleanRulesMember1(), $this->getCustomFieldDefinitionBooleanRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionBooleanRulesMember1(), $this->getCustomFieldDefinitionBooleanRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionBoolean_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionBoolean_rulesMember1
     * @param CustomFieldDefinitionBoolean_rulesMember1|null $value Value to set for the CustomFieldDefinitionBoolean_rulesMember1 property.
    */
    public function setCustomFieldDefinitionBooleanRulesMember1(?CustomFieldDefinitionBoolean_rulesMember1 $value): void {
        $this->customFieldDefinitionBoolean_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionBoolean_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionBoolean_rulesMember2
     * @param CustomFieldDefinitionBoolean_rulesMember2|null $value Value to set for the CustomFieldDefinitionBoolean_rulesMember2 property.
    */
    public function setCustomFieldDefinitionBooleanRulesMember2(?CustomFieldDefinitionBoolean_rulesMember2 $value): void {
        $this->customFieldDefinitionBoolean_rulesMember2 = $value;
    }

}
