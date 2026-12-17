<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsText_requiredWhenMember1, CustomFieldDefinitionVisibleWhenGroup
*/
class CustomFieldDefinitionConfigFieldsText_requiredWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsText_requiredWhenMember1|null $customFieldDefinitionConfigFieldsText_requiredWhenMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsText_requiredWhenMember1
    */
    private ?CustomFieldDefinitionConfigFieldsText_requiredWhenMember1 $customFieldDefinitionConfigFieldsText_requiredWhenMember1 = null;
    
    /**
     * @var CustomFieldDefinitionVisibleWhenGroup|null $customFieldDefinitionVisibleWhenGroup Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
    */
    private ?CustomFieldDefinitionVisibleWhenGroup $customFieldDefinitionVisibleWhenGroup = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsText_requiredWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsText_requiredWhen {
        $result = new CustomFieldDefinitionConfigFieldsText_requiredWhen();
        $result->setCustomFieldDefinitionConfigFieldsTextRequiredWhenMember1(new CustomFieldDefinitionConfigFieldsText_requiredWhenMember1());
        $result->setCustomFieldDefinitionVisibleWhenGroup(new CustomFieldDefinitionVisibleWhenGroup());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsText_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsText_requiredWhenMember1
     * @return CustomFieldDefinitionConfigFieldsText_requiredWhenMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsTextRequiredWhenMember1(): ?CustomFieldDefinitionConfigFieldsText_requiredWhenMember1 {
        return $this->customFieldDefinitionConfigFieldsText_requiredWhenMember1;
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
        if ($this->getCustomFieldDefinitionConfigFieldsTextRequiredWhenMember1() !== null || $this->getCustomFieldDefinitionVisibleWhenGroup() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsTextRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsTextRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsText_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsText_requiredWhenMember1
     * @param CustomFieldDefinitionConfigFieldsText_requiredWhenMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsText_requiredWhenMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsTextRequiredWhenMember1(?CustomFieldDefinitionConfigFieldsText_requiredWhenMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsText_requiredWhenMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionVisibleWhenGroup property value. Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
     * @param CustomFieldDefinitionVisibleWhenGroup|null $value Value to set for the CustomFieldDefinitionVisibleWhenGroup property.
    */
    public function setCustomFieldDefinitionVisibleWhenGroup(?CustomFieldDefinitionVisibleWhenGroup $value): void {
        $this->customFieldDefinitionVisibleWhenGroup = $value;
    }

}
