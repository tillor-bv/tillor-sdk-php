<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionJson_rulesMember1, CustomFieldDefinitionJson_rulesMember2
*/
class CustomFieldDefinitionJson_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionJson_rulesMember1|null $customFieldDefinitionJson_rulesMember1 Composed type representation for type CustomFieldDefinitionJson_rulesMember1
    */
    private ?CustomFieldDefinitionJson_rulesMember1 $customFieldDefinitionJson_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionJson_rulesMember2|null $customFieldDefinitionJson_rulesMember2 Composed type representation for type CustomFieldDefinitionJson_rulesMember2
    */
    private ?CustomFieldDefinitionJson_rulesMember2 $customFieldDefinitionJson_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionJson_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionJson_rules {
        $result = new CustomFieldDefinitionJson_rules();
        $result->setCustomFieldDefinitionJsonRulesMember1(new CustomFieldDefinitionJson_rulesMember1());
        $result->setCustomFieldDefinitionJsonRulesMember2(new CustomFieldDefinitionJson_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionJson_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionJson_rulesMember1
     * @return CustomFieldDefinitionJson_rulesMember1|null
    */
    public function getCustomFieldDefinitionJsonRulesMember1(): ?CustomFieldDefinitionJson_rulesMember1 {
        return $this->customFieldDefinitionJson_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionJson_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionJson_rulesMember2
     * @return CustomFieldDefinitionJson_rulesMember2|null
    */
    public function getCustomFieldDefinitionJsonRulesMember2(): ?CustomFieldDefinitionJson_rulesMember2 {
        return $this->customFieldDefinitionJson_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionJsonRulesMember1() !== null || $this->getCustomFieldDefinitionJsonRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionJsonRulesMember1(), $this->getCustomFieldDefinitionJsonRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionJsonRulesMember1(), $this->getCustomFieldDefinitionJsonRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionJson_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionJson_rulesMember1
     * @param CustomFieldDefinitionJson_rulesMember1|null $value Value to set for the CustomFieldDefinitionJson_rulesMember1 property.
    */
    public function setCustomFieldDefinitionJsonRulesMember1(?CustomFieldDefinitionJson_rulesMember1 $value): void {
        $this->customFieldDefinitionJson_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionJson_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionJson_rulesMember2
     * @param CustomFieldDefinitionJson_rulesMember2|null $value Value to set for the CustomFieldDefinitionJson_rulesMember2 property.
    */
    public function setCustomFieldDefinitionJsonRulesMember2(?CustomFieldDefinitionJson_rulesMember2 $value): void {
        $this->customFieldDefinitionJson_rulesMember2 = $value;
    }

}
