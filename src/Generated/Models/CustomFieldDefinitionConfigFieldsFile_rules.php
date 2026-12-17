<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsFile_rulesMember1, CustomFieldDefinitionConfigFieldsFile_rulesMember2
*/
class CustomFieldDefinitionConfigFieldsFile_rules implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsFile_rulesMember1|null $customFieldDefinitionConfigFieldsFile_rulesMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsFile_rulesMember1
    */
    private ?CustomFieldDefinitionConfigFieldsFile_rulesMember1 $customFieldDefinitionConfigFieldsFile_rulesMember1 = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsFile_rulesMember2|null $customFieldDefinitionConfigFieldsFile_rulesMember2 Composed type representation for type CustomFieldDefinitionConfigFieldsFile_rulesMember2
    */
    private ?CustomFieldDefinitionConfigFieldsFile_rulesMember2 $customFieldDefinitionConfigFieldsFile_rulesMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsFile_rules
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsFile_rules {
        $result = new CustomFieldDefinitionConfigFieldsFile_rules();
        $result->setCustomFieldDefinitionConfigFieldsFileRulesMember1(new CustomFieldDefinitionConfigFieldsFile_rulesMember1());
        $result->setCustomFieldDefinitionConfigFieldsFileRulesMember2(new CustomFieldDefinitionConfigFieldsFile_rulesMember2());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsFile_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsFile_rulesMember1
     * @return CustomFieldDefinitionConfigFieldsFile_rulesMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsFileRulesMember1(): ?CustomFieldDefinitionConfigFieldsFile_rulesMember1 {
        return $this->customFieldDefinitionConfigFieldsFile_rulesMember1;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsFile_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsFile_rulesMember2
     * @return CustomFieldDefinitionConfigFieldsFile_rulesMember2|null
    */
    public function getCustomFieldDefinitionConfigFieldsFileRulesMember2(): ?CustomFieldDefinitionConfigFieldsFile_rulesMember2 {
        return $this->customFieldDefinitionConfigFieldsFile_rulesMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsFileRulesMember1() !== null || $this->getCustomFieldDefinitionConfigFieldsFileRulesMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsFileRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsFileRulesMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsFileRulesMember1(), $this->getCustomFieldDefinitionConfigFieldsFileRulesMember2());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsFile_rulesMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsFile_rulesMember1
     * @param CustomFieldDefinitionConfigFieldsFile_rulesMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsFile_rulesMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsFileRulesMember1(?CustomFieldDefinitionConfigFieldsFile_rulesMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsFile_rulesMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsFile_rulesMember2 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsFile_rulesMember2
     * @param CustomFieldDefinitionConfigFieldsFile_rulesMember2|null $value Value to set for the CustomFieldDefinitionConfigFieldsFile_rulesMember2 property.
    */
    public function setCustomFieldDefinitionConfigFieldsFileRulesMember2(?CustomFieldDefinitionConfigFieldsFile_rulesMember2 $value): void {
        $this->customFieldDefinitionConfigFieldsFile_rulesMember2 = $value;
    }

}
