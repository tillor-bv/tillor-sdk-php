<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionLongText_rulesMember1, CustomFieldDefinitionLongText_rulesMember2
*/
class CustomFieldDefinitionLongText_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionLongText_rulesMember1|null $customFieldDefinitionLongText_rulesMember1 Composed type representation for type CustomFieldDefinitionLongText_rulesMember1
    */
    private ?CustomFieldDefinitionLongText_rulesMember1 $customFieldDefinitionLongText_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionLongText_rulesMember2|null $customFieldDefinitionLongText_rulesMember2 Composed type representation for type CustomFieldDefinitionLongText_rulesMember2
    */
    private ?CustomFieldDefinitionLongText_rulesMember2 $customFieldDefinitionLongText_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionLongText_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionLongText_rules {
        $result = new CustomFieldDefinitionLongText_rules();
        $result->setCustomFieldDefinitionLongTextRulesMember1(new CustomFieldDefinitionLongText_rulesMember1());
        $result->setCustomFieldDefinitionLongTextRulesMember2(new CustomFieldDefinitionLongText_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionLongText_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionLongText_rulesMember1
     * @return CustomFieldDefinitionLongText_rulesMember1|null
    */
    public function getCustomFieldDefinitionLongTextRulesMember1(): ?CustomFieldDefinitionLongText_rulesMember1 {
        return $this->customFieldDefinitionLongText_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionLongText_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionLongText_rulesMember2
     * @return CustomFieldDefinitionLongText_rulesMember2|null
    */
    public function getCustomFieldDefinitionLongTextRulesMember2(): ?CustomFieldDefinitionLongText_rulesMember2 {
        return $this->customFieldDefinitionLongText_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionLongTextRulesMember1() !== null || $this->getCustomFieldDefinitionLongTextRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionLongTextRulesMember1(), $this->getCustomFieldDefinitionLongTextRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionLongTextRulesMember1(), $this->getCustomFieldDefinitionLongTextRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionLongText_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionLongText_rulesMember1
     * @param CustomFieldDefinitionLongText_rulesMember1|null $value Value to set for the CustomFieldDefinitionLongText_rulesMember1 property.
    */
    public function setCustomFieldDefinitionLongTextRulesMember1(?CustomFieldDefinitionLongText_rulesMember1 $value): void {
        $this->customFieldDefinitionLongText_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionLongText_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionLongText_rulesMember2
     * @param CustomFieldDefinitionLongText_rulesMember2|null $value Value to set for the CustomFieldDefinitionLongText_rulesMember2 property.
    */
    public function setCustomFieldDefinitionLongTextRulesMember2(?CustomFieldDefinitionLongText_rulesMember2 $value): void {
        $this->customFieldDefinitionLongText_rulesMember2 = $value;
    }

}
