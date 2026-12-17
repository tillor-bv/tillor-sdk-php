<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionText_rulesMember1, CustomFieldDefinitionText_rulesMember2
*/
class CustomFieldDefinitionText_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionText_rulesMember1|null $customFieldDefinitionText_rulesMember1 Composed type representation for type CustomFieldDefinitionText_rulesMember1
    */
    private ?CustomFieldDefinitionText_rulesMember1 $customFieldDefinitionText_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionText_rulesMember2|null $customFieldDefinitionText_rulesMember2 Composed type representation for type CustomFieldDefinitionText_rulesMember2
    */
    private ?CustomFieldDefinitionText_rulesMember2 $customFieldDefinitionText_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionText_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionText_rules {
        $result = new CustomFieldDefinitionText_rules();
        $result->setCustomFieldDefinitionTextRulesMember1(new CustomFieldDefinitionText_rulesMember1());
        $result->setCustomFieldDefinitionTextRulesMember2(new CustomFieldDefinitionText_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionText_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionText_rulesMember1
     * @return CustomFieldDefinitionText_rulesMember1|null
    */
    public function getCustomFieldDefinitionTextRulesMember1(): ?CustomFieldDefinitionText_rulesMember1 {
        return $this->customFieldDefinitionText_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionText_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionText_rulesMember2
     * @return CustomFieldDefinitionText_rulesMember2|null
    */
    public function getCustomFieldDefinitionTextRulesMember2(): ?CustomFieldDefinitionText_rulesMember2 {
        return $this->customFieldDefinitionText_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionTextRulesMember1() !== null || $this->getCustomFieldDefinitionTextRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionTextRulesMember1(), $this->getCustomFieldDefinitionTextRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionTextRulesMember1(), $this->getCustomFieldDefinitionTextRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionText_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionText_rulesMember1
     * @param CustomFieldDefinitionText_rulesMember1|null $value Value to set for the CustomFieldDefinitionText_rulesMember1 property.
    */
    public function setCustomFieldDefinitionTextRulesMember1(?CustomFieldDefinitionText_rulesMember1 $value): void {
        $this->customFieldDefinitionText_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionText_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionText_rulesMember2
     * @param CustomFieldDefinitionText_rulesMember2|null $value Value to set for the CustomFieldDefinitionText_rulesMember2 property.
    */
    public function setCustomFieldDefinitionTextRulesMember2(?CustomFieldDefinitionText_rulesMember2 $value): void {
        $this->customFieldDefinitionText_rulesMember2 = $value;
    }

}
