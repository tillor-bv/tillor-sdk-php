<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionSelect_rulesMember1, CustomFieldDefinitionSelect_rulesMember2
*/
class CustomFieldDefinitionSelect_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionSelect_rulesMember1|null $customFieldDefinitionSelect_rulesMember1 Composed type representation for type CustomFieldDefinitionSelect_rulesMember1
    */
    private ?CustomFieldDefinitionSelect_rulesMember1 $customFieldDefinitionSelect_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionSelect_rulesMember2|null $customFieldDefinitionSelect_rulesMember2 Composed type representation for type CustomFieldDefinitionSelect_rulesMember2
    */
    private ?CustomFieldDefinitionSelect_rulesMember2 $customFieldDefinitionSelect_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionSelect_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionSelect_rules {
        $result = new CustomFieldDefinitionSelect_rules();
        $result->setCustomFieldDefinitionSelectRulesMember1(new CustomFieldDefinitionSelect_rulesMember1());
        $result->setCustomFieldDefinitionSelectRulesMember2(new CustomFieldDefinitionSelect_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionSelect_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionSelect_rulesMember1
     * @return CustomFieldDefinitionSelect_rulesMember1|null
    */
    public function getCustomFieldDefinitionSelectRulesMember1(): ?CustomFieldDefinitionSelect_rulesMember1 {
        return $this->customFieldDefinitionSelect_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionSelect_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionSelect_rulesMember2
     * @return CustomFieldDefinitionSelect_rulesMember2|null
    */
    public function getCustomFieldDefinitionSelectRulesMember2(): ?CustomFieldDefinitionSelect_rulesMember2 {
        return $this->customFieldDefinitionSelect_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionSelectRulesMember1() !== null || $this->getCustomFieldDefinitionSelectRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionSelectRulesMember1(), $this->getCustomFieldDefinitionSelectRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionSelectRulesMember1(), $this->getCustomFieldDefinitionSelectRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionSelect_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionSelect_rulesMember1
     * @param CustomFieldDefinitionSelect_rulesMember1|null $value Value to set for the CustomFieldDefinitionSelect_rulesMember1 property.
    */
    public function setCustomFieldDefinitionSelectRulesMember1(?CustomFieldDefinitionSelect_rulesMember1 $value): void {
        $this->customFieldDefinitionSelect_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionSelect_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionSelect_rulesMember2
     * @param CustomFieldDefinitionSelect_rulesMember2|null $value Value to set for the CustomFieldDefinitionSelect_rulesMember2 property.
    */
    public function setCustomFieldDefinitionSelectRulesMember2(?CustomFieldDefinitionSelect_rulesMember2 $value): void {
        $this->customFieldDefinitionSelect_rulesMember2 = $value;
    }

}
