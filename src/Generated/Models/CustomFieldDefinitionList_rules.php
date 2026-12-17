<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionList_rulesMember1, CustomFieldDefinitionList_rulesMember2
*/
class CustomFieldDefinitionList_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionList_rulesMember1|null $customFieldDefinitionList_rulesMember1 Composed type representation for type CustomFieldDefinitionList_rulesMember1
    */
    private ?CustomFieldDefinitionList_rulesMember1 $customFieldDefinitionList_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionList_rulesMember2|null $customFieldDefinitionList_rulesMember2 Composed type representation for type CustomFieldDefinitionList_rulesMember2
    */
    private ?CustomFieldDefinitionList_rulesMember2 $customFieldDefinitionList_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionList_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionList_rules {
        $result = new CustomFieldDefinitionList_rules();
        $result->setCustomFieldDefinitionListRulesMember1(new CustomFieldDefinitionList_rulesMember1());
        $result->setCustomFieldDefinitionListRulesMember2(new CustomFieldDefinitionList_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionList_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionList_rulesMember1
     * @return CustomFieldDefinitionList_rulesMember1|null
    */
    public function getCustomFieldDefinitionListRulesMember1(): ?CustomFieldDefinitionList_rulesMember1 {
        return $this->customFieldDefinitionList_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionList_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionList_rulesMember2
     * @return CustomFieldDefinitionList_rulesMember2|null
    */
    public function getCustomFieldDefinitionListRulesMember2(): ?CustomFieldDefinitionList_rulesMember2 {
        return $this->customFieldDefinitionList_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionListRulesMember1() !== null || $this->getCustomFieldDefinitionListRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionListRulesMember1(), $this->getCustomFieldDefinitionListRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionListRulesMember1(), $this->getCustomFieldDefinitionListRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionList_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionList_rulesMember1
     * @param CustomFieldDefinitionList_rulesMember1|null $value Value to set for the CustomFieldDefinitionList_rulesMember1 property.
    */
    public function setCustomFieldDefinitionListRulesMember1(?CustomFieldDefinitionList_rulesMember1 $value): void {
        $this->customFieldDefinitionList_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionList_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionList_rulesMember2
     * @param CustomFieldDefinitionList_rulesMember2|null $value Value to set for the CustomFieldDefinitionList_rulesMember2 property.
    */
    public function setCustomFieldDefinitionListRulesMember2(?CustomFieldDefinitionList_rulesMember2 $value): void {
        $this->customFieldDefinitionList_rulesMember2 = $value;
    }

}
