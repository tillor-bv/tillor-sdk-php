<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionNumber_rulesMember1, CustomFieldDefinitionNumber_rulesMember2
*/
class CustomFieldDefinitionNumber_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionNumber_rulesMember1|null $customFieldDefinitionNumber_rulesMember1 Composed type representation for type CustomFieldDefinitionNumber_rulesMember1
    */
    private ?CustomFieldDefinitionNumber_rulesMember1 $customFieldDefinitionNumber_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionNumber_rulesMember2|null $customFieldDefinitionNumber_rulesMember2 Composed type representation for type CustomFieldDefinitionNumber_rulesMember2
    */
    private ?CustomFieldDefinitionNumber_rulesMember2 $customFieldDefinitionNumber_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionNumber_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionNumber_rules {
        $result = new CustomFieldDefinitionNumber_rules();
        $result->setCustomFieldDefinitionNumberRulesMember1(new CustomFieldDefinitionNumber_rulesMember1());
        $result->setCustomFieldDefinitionNumberRulesMember2(new CustomFieldDefinitionNumber_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionNumber_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionNumber_rulesMember1
     * @return CustomFieldDefinitionNumber_rulesMember1|null
    */
    public function getCustomFieldDefinitionNumberRulesMember1(): ?CustomFieldDefinitionNumber_rulesMember1 {
        return $this->customFieldDefinitionNumber_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionNumber_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionNumber_rulesMember2
     * @return CustomFieldDefinitionNumber_rulesMember2|null
    */
    public function getCustomFieldDefinitionNumberRulesMember2(): ?CustomFieldDefinitionNumber_rulesMember2 {
        return $this->customFieldDefinitionNumber_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionNumberRulesMember1() !== null || $this->getCustomFieldDefinitionNumberRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionNumberRulesMember1(), $this->getCustomFieldDefinitionNumberRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionNumberRulesMember1(), $this->getCustomFieldDefinitionNumberRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionNumber_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionNumber_rulesMember1
     * @param CustomFieldDefinitionNumber_rulesMember1|null $value Value to set for the CustomFieldDefinitionNumber_rulesMember1 property.
    */
    public function setCustomFieldDefinitionNumberRulesMember1(?CustomFieldDefinitionNumber_rulesMember1 $value): void {
        $this->customFieldDefinitionNumber_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionNumber_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionNumber_rulesMember2
     * @param CustomFieldDefinitionNumber_rulesMember2|null $value Value to set for the CustomFieldDefinitionNumber_rulesMember2 property.
    */
    public function setCustomFieldDefinitionNumberRulesMember2(?CustomFieldDefinitionNumber_rulesMember2 $value): void {
        $this->customFieldDefinitionNumber_rulesMember2 = $value;
    }

}
