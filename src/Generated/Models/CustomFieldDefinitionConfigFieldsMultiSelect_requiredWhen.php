<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1, CustomFieldDefinitionVisibleWhenGroup
*/
class CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1|null $customFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1
    */
    private ?CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1 $customFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1 = null;
    
    /**
     * @var CustomFieldDefinitionVisibleWhenGroup|null $customFieldDefinitionVisibleWhenGroup Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
    */
    private ?CustomFieldDefinitionVisibleWhenGroup $customFieldDefinitionVisibleWhenGroup = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhen {
        $result = new CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhen();
        $result->setCustomFieldDefinitionConfigFieldsMultiSelectRequiredWhenMember1(new CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1());
        $result->setCustomFieldDefinitionVisibleWhenGroup(new CustomFieldDefinitionVisibleWhenGroup());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1
     * @return CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsMultiSelectRequiredWhenMember1(): ?CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1 {
        return $this->customFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1;
    }

    /**
     * Gets the CustomFieldDefinitionVisibleWhenGroup property value. Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
     * @return CustomFieldDefinitionVisibleWhenGroup|null
    */
    public function getCustomFieldDefinitionVisibleWhenGroup(): ?CustomFieldDefinitionVisibleWhenGroup {
        return $this->customFieldDefinitionVisibleWhenGroup;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsMultiSelectRequiredWhenMember1() !== null || $this->getCustomFieldDefinitionVisibleWhenGroup() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsMultiSelectRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsMultiSelectRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1
     * @param CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsMultiSelectRequiredWhenMember1(?CustomFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsMultiSelect_requiredWhenMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionVisibleWhenGroup property value. Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
     * @param CustomFieldDefinitionVisibleWhenGroup|null $value Value to set for the CustomFieldDefinitionVisibleWhenGroup property.
    */
    public function setCustomFieldDefinitionVisibleWhenGroup(?CustomFieldDefinitionVisibleWhenGroup $value): void {
        $this->customFieldDefinitionVisibleWhenGroup = $value;
    }

}
