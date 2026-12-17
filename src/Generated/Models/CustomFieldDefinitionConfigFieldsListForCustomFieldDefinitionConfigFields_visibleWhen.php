<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1, CustomFieldDefinitionVisibleWhenGroup
*/
class CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhen implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1|null $customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1 Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1
    */
    private ?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1 $customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1 = null;
    
    /**
     * @var CustomFieldDefinitionVisibleWhenGroup|null $customFieldDefinitionVisibleWhenGroup Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
    */
    private ?CustomFieldDefinitionVisibleWhenGroup $customFieldDefinitionVisibleWhenGroup = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhen
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhen {
        $result = new CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhen();
        $result->setCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsVisibleWhenMember1(new CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1());
        $result->setCustomFieldDefinitionVisibleWhenGroup(new CustomFieldDefinitionVisibleWhenGroup());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1
     * @return CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1|null
    */
    public function getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsVisibleWhenMember1(): ?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1 {
        return $this->customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1;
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
        if ($this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsVisibleWhenMember1() !== null || $this->getCustomFieldDefinitionVisibleWhenGroup() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsVisibleWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsVisibleWhenMember1(), $this->getCustomFieldDefinitionVisibleWhenGroup());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1 property value. Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1
     * @param CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1|null $value Value to set for the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1 property.
    */
    public function setCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFieldsVisibleWhenMember1(?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1 $value): void {
        $this->customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields_visibleWhenMember1 = $value;
    }

    /**
     * Sets the CustomFieldDefinitionVisibleWhenGroup property value. Composed type representation for type CustomFieldDefinitionVisibleWhenGroup
     * @param CustomFieldDefinitionVisibleWhenGroup|null $value Value to set for the CustomFieldDefinitionVisibleWhenGroup property.
    */
    public function setCustomFieldDefinitionVisibleWhenGroup(?CustomFieldDefinitionVisibleWhenGroup $value): void {
        $this->customFieldDefinitionVisibleWhenGroup = $value;
    }

}
