<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsJson_rulesMember1, CustomFieldDefinitionConfigFieldsJson_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsJson_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsJson_rulesMember1|null $customFieldDefinitionConfigFieldsJson_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsJson_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsJson_rulesMember1 $customFieldDefinitionConfigFieldsJson_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsJson_rulesMember2|null $customFieldDefinitionConfigFieldsJson_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsJson_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsJson_rulesMember2 $customFieldDefinitionConfigFieldsJson_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsJson_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsJson_rules {
        $result = new CustomFieldDefinitionConfigFieldsJson_rules();
        $result->setCustomFieldDefinitionConfigFieldsJsonRulesMember1(new CustomFieldDefinitionConfigFieldsJson_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsJsonRulesMember2(new CustomFieldDefinitionConfigFieldsJson_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsJson_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsJson_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsJson_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsJsonRulesMember1(): ?CustomFieldDefinitionConfigFieldsJson_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsJson_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsJson_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsJson_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsJson_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsJsonRulesMember2(): ?CustomFieldDefinitionConfigFieldsJson_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsJson_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsJsonRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsJsonRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsJsonRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsJsonRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsJsonRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsJsonRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsJson_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsJson_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsJson_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsJson_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsJsonRulesMember1(?CustomFieldDefinitionConfigFieldsJson_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsJson_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsJson_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsJson_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsJson_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsJson_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsJsonRulesMember2(?CustomFieldDefinitionConfigFieldsJson_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsJson_rulesMember2 = $value;
    }

}
