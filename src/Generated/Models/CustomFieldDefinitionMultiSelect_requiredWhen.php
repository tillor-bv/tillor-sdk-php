<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionMultiSelect_requiredWhenMember1, CustomFieldDefinitionVisibleWhenGroup
*/
class CustomFieldDefinitionMultiSelect_requiredWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionMultiSelect_requiredWhenMember1|null $customFieldDefinitionMultiSelect_requiredWhenMember1 Composed type representation for type CustomFieldDefinitionMultiSelect_requiredWhenMember1
    */
    private ?CustomFieldDefinitionMultiSelect_requiredWhenMember1 $customFieldDefinitionMultiSelect_requiredWhenMember1 = null;
    
    /**
     * @var CustomFieldDefinitionVisibleWhenGroup|null $customFieldDefinitionVisibleWhenGroup Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
    */
    private ?CustomFieldDefinitionVisibleWhenGroup $customFieldDefinitionVisibleWhenGroup = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionMultiSelect_requiredWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionMultiSelect_requiredWhen {
        $result = new CustomFieldDefinitionMultiSelect_requiredWhen();
        $result->setCustomFieldDefinitionMultiSelectRequiredWhenMember1(new CustomFieldDefinitionMultiSelect_requiredWhenMember1());
        $result->setCustomFieldDefinitionVisibleWhenGroup(new CustomFieldDefinitionVisibleWhenGroup());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionMultiSelect_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionMultiSelect_requiredWhenMember1
     * @return CustomFieldDefinitionMultiSelect_requiredWhenMember1|null
    */
    public function getCustomFieldDefinitionMultiSelectRequiredWhenMember1(): ?CustomFieldDefinitionMultiSelect_requiredWhenMember1 {
        return $this->customFieldDefinitionMultiSelect_requiredWhenMember1;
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
        if ($this->getCustomFieldDefinitionMultiSelectRequiredWhenMember1() !== null || $this->getCustomFieldDefinitionVisibleWhenGroup() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionMultiSelectRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionMultiSelectRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
    }

    /**
     * Sets the CustomFieldDefinitionMultiSelect_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionMultiSelect_requiredWhenMember1
     * @param CustomFieldDefinitionMultiSelect_requiredWhenMember1|null $value Value to set for the CustomFieldDefinitionMultiSelect_requiredWhenMember1 property.
    */
    public function setCustomFieldDefinitionMultiSelectRequiredWhenMember1(?CustomFieldDefinitionMultiSelect_requiredWhenMember1 $value): void {
        $this->customFieldDefinitionMultiSelect_requiredWhenMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionVisibleWhenGroup property value. Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
     * @param CustomFieldDefinitionVisibleWhenGroup|null $value Value to set for the CustomFieldDefinitionVisibleWhenGroup property.
    */
    public function setCustomFieldDefinitionVisibleWhenGroup(?CustomFieldDefinitionVisibleWhenGroup $value): void {
        $this->customFieldDefinitionVisibleWhenGroup = $value;
    }

}
