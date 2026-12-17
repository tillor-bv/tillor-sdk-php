<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionFile_rulesMember1, CustomFieldDefinitionFile_rulesMember2
*/
class CustomFieldDefinitionFile_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionFile_rulesMember1|null $customFieldDefinitionFile_rulesMember1 Composed type representation for type CustomFieldDefinitionFile_rulesMember1
    */
    private ?CustomFieldDefinitionFile_rulesMember1 $customFieldDefinitionFile_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionFile_rulesMember2|null $customFieldDefinitionFile_rulesMember2 Composed type representation for type CustomFieldDefinitionFile_rulesMember2
    */
    private ?CustomFieldDefinitionFile_rulesMember2 $customFieldDefinitionFile_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionFile_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionFile_rules {
        $result = new CustomFieldDefinitionFile_rules();
        $result->setCustomFieldDefinitionFileRulesMember1(new CustomFieldDefinitionFile_rulesMember1());
        $result->setCustomFieldDefinitionFileRulesMember2(new CustomFieldDefinitionFile_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionFile_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionFile_rulesMember1
     * @return CustomFieldDefinitionFile_rulesMember1|null
    */
    public function getCustomFieldDefinitionFileRulesMember1(): ?CustomFieldDefinitionFile_rulesMember1 {
        return $this->customFieldDefinitionFile_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionFile_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionFile_rulesMember2
     * @return CustomFieldDefinitionFile_rulesMember2|null
    */
    public function getCustomFieldDefinitionFileRulesMember2(): ?CustomFieldDefinitionFile_rulesMember2 {
        return $this->customFieldDefinitionFile_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionFileRulesMember1() !== null || $this->getCustomFieldDefinitionFileRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionFileRulesMember1(), $this->getCustomFieldDefinitionFileRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionFileRulesMember1(), $this->getCustomFieldDefinitionFileRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionFile_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionFile_rulesMember1
     * @param CustomFieldDefinitionFile_rulesMember1|null $value Value to set for the CustomFieldDefinitionFile_rulesMember1 property.
    */
    public function setCustomFieldDefinitionFileRulesMember1(?CustomFieldDefinitionFile_rulesMember1 $value): void {
        $this->customFieldDefinitionFile_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionFile_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionFile_rulesMember2
     * @param CustomFieldDefinitionFile_rulesMember2|null $value Value to set for the CustomFieldDefinitionFile_rulesMember2 property.
    */
    public function setCustomFieldDefinitionFileRulesMember2(?CustomFieldDefinitionFile_rulesMember2 $value): void {
        $this->customFieldDefinitionFile_rulesMember2 = $value;
    }

}
