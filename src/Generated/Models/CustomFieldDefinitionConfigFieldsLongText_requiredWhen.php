<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1, CustomFieldDefinitionVisibleWhenGroup
*/
class CustomFieldDefinitionConfigFieldsLongText_requiredWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1|null $customFieldDefinitionConfigFieldsLongText_requiredWhenMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1
    */
    private ?CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1 $customFieldDefinitionConfigFieldsLongText_requiredWhenMember1 = null;
    
    /**
     * @var CustomFieldDefinitionVisibleWhenGroup|null $customFieldDefinitionVisibleWhenGroup Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
    */
    private ?CustomFieldDefinitionVisibleWhenGroup $customFieldDefinitionVisibleWhenGroup = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsLongText_requiredWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsLongText_requiredWhen {
        $result = new CustomFieldDefinitionConfigFieldsLongText_requiredWhen();
        $result->setCustomFieldDefinitionConfigFieldsLongTextRequiredWhenMember1(new CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1());
        $result->setCustomFieldDefinitionVisibleWhenGroup(new CustomFieldDefinitionVisibleWhenGroup());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1
     * @return CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsLongTextRequiredWhenMember1(): ?CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1 {
        return $this->customFieldDefinitionConfigFieldsLongText_requiredWhenMember1;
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
        if ($this->getCustomFieldDefinitionConfigFieldsLongTextRequiredWhenMember1() !== null || $this->getCustomFieldDefinitionVisibleWhenGroup() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsLongTextRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsLongTextRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1
     * @param CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsLongTextRequiredWhenMember1(?CustomFieldDefinitionConfigFieldsLongText_requiredWhenMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsLongText_requiredWhenMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionVisibleWhenGroup property value. Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
     * @param CustomFieldDefinitionVisibleWhenGroup|null $value Value to set for the CustomFieldDefinitionVisibleWhenGroup property.
    */
    public function setCustomFieldDefinitionVisibleWhenGroup(?CustomFieldDefinitionVisibleWhenGroup $value): void {
        $this->customFieldDefinitionVisibleWhenGroup = $value;
    }

}
