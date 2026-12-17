<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsReference_rulesMember1, CustomFieldDefinitionConfigFieldsReference_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsReference_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsReference_rulesMember1|null $customFieldDefinitionConfigFieldsReference_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsReference_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsReference_rulesMember1 $customFieldDefinitionConfigFieldsReference_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsReference_rulesMember2|null $customFieldDefinitionConfigFieldsReference_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsReference_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsReference_rulesMember2 $customFieldDefinitionConfigFieldsReference_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsReference_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsReference_rules {
        $result = new CustomFieldDefinitionConfigFieldsReference_rules();
        $result->setCustomFieldDefinitionConfigFieldsReferenceRulesMember1(new CustomFieldDefinitionConfigFieldsReference_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsReferenceRulesMember2(new CustomFieldDefinitionConfigFieldsReference_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsReference_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsReference_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsReferenceRulesMember1(): ?CustomFieldDefinitionConfigFieldsReference_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsReference_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsReference_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsReference_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsReferenceRulesMember2(): ?CustomFieldDefinitionConfigFieldsReference_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsReference_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsReferenceRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsReferenceRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsReferenceRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsReferenceRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsReferenceRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsReferenceRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsReference_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsReference_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsReference_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsReferenceRulesMember1(?CustomFieldDefinitionConfigFieldsReference_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsReference_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsReference_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsReference_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsReference_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsReferenceRulesMember2(?CustomFieldDefinitionConfigFieldsReference_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsReference_rulesMember2 = $value;
    }

}
