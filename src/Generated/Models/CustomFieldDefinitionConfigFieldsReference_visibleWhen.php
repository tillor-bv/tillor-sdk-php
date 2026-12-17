<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1, CustomFieldDefinitionVisibleWhenGroup
*/
class CustomFieldDefinitionConfigFieldsReference_visibleWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1|null $customFieldDefinitionConfigFieldsReference_visibleWhenMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1
    */
    private ?CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1 $customFieldDefinitionConfigFieldsReference_visibleWhenMember1 = null;
    
    /**
     * @var CustomFieldDefinitionVisibleWhenGroup|null $customFieldDefinitionVisibleWhenGroup Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
    */
    private ?CustomFieldDefinitionVisibleWhenGroup $customFieldDefinitionVisibleWhenGroup = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsReference_visibleWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsReference_visibleWhen {
        $result = new CustomFieldDefinitionConfigFieldsReference_visibleWhen();
        $result->setCustomFieldDefinitionConfigFieldsReferenceVisibleWhenMember1(new CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1());
        $result->setCustomFieldDefinitionVisibleWhenGroup(new CustomFieldDefinitionVisibleWhenGroup());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1
     * @return CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsReferenceVisibleWhenMember1(): ?CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1 {
        return $this->customFieldDefinitionConfigFieldsReference_visibleWhenMember1;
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
        if ($this->getCustomFieldDefinitionConfigFieldsReferenceVisibleWhenMember1() !== null || $this->getCustomFieldDefinitionVisibleWhenGroup() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsReferenceVisibleWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsReferenceVisibleWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1
     * @param CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsReferenceVisibleWhenMember1(?CustomFieldDefinitionConfigFieldsReference_visibleWhenMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsReference_visibleWhenMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionVisibleWhenGroup property value. Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
     * @param CustomFieldDefinitionVisibleWhenGroup|null $value Value to set for the CustomFieldDefinitionVisibleWhenGroup property.
    */
    public function setCustomFieldDefinitionVisibleWhenGroup(?CustomFieldDefinitionVisibleWhenGroup $value): void {
        $this->customFieldDefinitionVisibleWhenGroup = $value;
    }

}
