<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionDate_rulesMember1, CustomFieldDefinitionDate_rulesMember2
*/
class CustomFieldDefinitionDate_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionDate_rulesMember1|null $customFieldDefinitionDate_rulesMember1 Composed type representation for type CustomFieldDefinitionDate_rulesMember1
    */
    private ?CustomFieldDefinitionDate_rulesMember1 $customFieldDefinitionDate_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionDate_rulesMember2|null $customFieldDefinitionDate_rulesMember2 Composed type representation for type CustomFieldDefinitionDate_rulesMember2
    */
    private ?CustomFieldDefinitionDate_rulesMember2 $customFieldDefinitionDate_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionDate_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionDate_rules {
        $result = new CustomFieldDefinitionDate_rules();
        $result->setCustomFieldDefinitionDateRulesMember1(new CustomFieldDefinitionDate_rulesMember1());
        $result->setCustomFieldDefinitionDateRulesMember2(new CustomFieldDefinitionDate_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionDate_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionDate_rulesMember1
     * @return CustomFieldDefinitionDate_rulesMember1|null
    */
    public function getCustomFieldDefinitionDateRulesMember1(): ?CustomFieldDefinitionDate_rulesMember1 {
        return $this->customFieldDefinitionDate_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionDate_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionDate_rulesMember2
     * @return CustomFieldDefinitionDate_rulesMember2|null
    */
    public function getCustomFieldDefinitionDateRulesMember2(): ?CustomFieldDefinitionDate_rulesMember2 {
        return $this->customFieldDefinitionDate_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionDateRulesMember1() !== null || $this->getCustomFieldDefinitionDateRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionDateRulesMember1(), $this->getCustomFieldDefinitionDateRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionDateRulesMember1(), $this->getCustomFieldDefinitionDateRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionDate_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionDate_rulesMember1
     * @param CustomFieldDefinitionDate_rulesMember1|null $value Value to set for the CustomFieldDefinitionDate_rulesMember1 property.
    */
    public function setCustomFieldDefinitionDateRulesMember1(?CustomFieldDefinitionDate_rulesMember1 $value): void {
        $this->customFieldDefinitionDate_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionDate_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionDate_rulesMember2
     * @param CustomFieldDefinitionDate_rulesMember2|null $value Value to set for the CustomFieldDefinitionDate_rulesMember2 property.
    */
    public function setCustomFieldDefinitionDateRulesMember2(?CustomFieldDefinitionDate_rulesMember2 $value): void {
        $this->customFieldDefinitionDate_rulesMember2 = $value;
    }

}
