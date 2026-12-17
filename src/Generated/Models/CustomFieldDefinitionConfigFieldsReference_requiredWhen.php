<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1, CustomFieldDefinitionVisibleWhenGroup
*/
class CustomFieldDefinitionConfigFieldsReference_requiredWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1|null $customFieldDefinitionConfigFieldsReference_requiredWhenMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1
    */
    private ?CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1 $customFieldDefinitionConfigFieldsReference_requiredWhenMember1 = null;
    
    /**
     * @var CustomFieldDefinitionVisibleWhenGroup|null $customFieldDefinitionVisibleWhenGroup Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
    */
    private ?CustomFieldDefinitionVisibleWhenGroup $customFieldDefinitionVisibleWhenGroup = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsReference_requiredWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsReference_requiredWhen {
        $result = new CustomFieldDefinitionConfigFieldsReference_requiredWhen();
        $result->setCustomFieldDefinitionConfigFieldsReferenceRequiredWhenMember1(new CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1());
        $result->setCustomFieldDefinitionVisibleWhenGroup(new CustomFieldDefinitionVisibleWhenGroup());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1
     * @return CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsReferenceRequiredWhenMember1(): ?CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1 {
        return $this->customFieldDefinitionConfigFieldsReference_requiredWhenMember1;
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
        if ($this->getCustomFieldDefinitionConfigFieldsReferenceRequiredWhenMember1() !== null || $this->getCustomFieldDefinitionVisibleWhenGroup() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsReferenceRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsReferenceRequiredWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1
     * @param CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsReferenceRequiredWhenMember1(?CustomFieldDefinitionConfigFieldsReference_requiredWhenMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsReference_requiredWhenMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionVisibleWhenGroup property value. Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
     * @param CustomFieldDefinitionVisibleWhenGroup|null $value Value to set for the CustomFieldDefinitionVisibleWhenGroup property.
    */
    public function setCustomFieldDefinitionVisibleWhenGroup(?CustomFieldDefinitionVisibleWhenGroup $value): void {
        $this->customFieldDefinitionVisibleWhenGroup = $value;
    }

}
