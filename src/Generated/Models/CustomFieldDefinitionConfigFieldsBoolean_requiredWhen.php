<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1, CustomFieldDefinitionVisibleWhenGroup
*/
class CustomFieldDefinitionConfigFieldsBoolean_requiredWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1|null $customFieldDefinitionConfigFieldsBoolean_requiredWhenMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1
    */
    private ?CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1 $customFieldDefinitionConfigFieldsBoolean_requiredWhenMember1 = null;
    
    /**
     * @var CustomFieldDefinitionVisibleWhenGroup|null $customFieldDefinitionVisibleWhenGroup Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
    */
    private ?CustomFieldDefinitionVisibleWhenGroup $customFieldDefinitionVisibleWhenGroup = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsBoolean_requiredWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsBoolean_requiredWhen {
        $result = new CustomFieldDefinitionConfigFieldsBoolean_requiredWhen();
        $result->setCustomFieldDefinitionConfigFieldsBooleanRequiredWhenMember1(new CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1());
        $result->setCustomFieldDefinitionVisibleWhenGroup(new CustomFieldDefinitionVisibleWhenGroup());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1
     * @return CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsBooleanRequiredWhenMember1(): ?CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1 {
        return $this->customFieldDefinitionConfigFieldsBoolean_requiredWhenMember1;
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
        if ($this->getCustomFieldDefinitionConfigFieldsBooleanRequiredWhenMember1() !== null || $this->getCustomFieldDefinitionVisibleWhenGroup() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsBooleanRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsBooleanRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1
     * @param CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsBooleanRequiredWhenMember1(?CustomFieldDefinitionConfigFieldsBoolean_requiredWhenMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsBoolean_requiredWhenMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionVisibleWhenGroup property value. Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
     * @param CustomFieldDefinitionVisibleWhenGroup|null $value Value to set for the CustomFieldDefinitionVisibleWhenGroup property.
    */
    public function setCustomFieldDefinitionVisibleWhenGroup(?CustomFieldDefinitionVisibleWhenGroup $value): void {
        $this->customFieldDefinitionVisibleWhenGroup = $value;
    }

}
