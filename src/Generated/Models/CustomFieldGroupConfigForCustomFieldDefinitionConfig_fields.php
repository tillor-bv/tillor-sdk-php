<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CustomFieldDefinitionConfigFieldsBoolean, CustomFieldDefinitionConfigFieldsCurrency, CustomFieldDefinitionConfigFieldsDate, CustomFieldDefinitionConfigFieldsFile, CustomFieldDefinitionConfigFieldsGroup, CustomFieldDefinitionConfigFieldsJson, CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields, CustomFieldDefinitionConfigFieldsLongText, CustomFieldDefinitionConfigFieldsMultiSelect, CustomFieldDefinitionConfigFieldsNumber, CustomFieldDefinitionConfigFieldsReference, CustomFieldDefinitionConfigFieldsSelect, CustomFieldDefinitionConfigFieldsText
*/
class CustomFieldGroupConfigForCustomFieldDefinitionConfig_fields implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionConfigFieldsBoolean|null $customFieldDefinitionConfigFieldsBoolean Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean
    */
    private ?CustomFieldDefinitionConfigFieldsBoolean $customFieldDefinitionConfigFieldsBoolean = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsCurrency|null $customFieldDefinitionConfigFieldsCurrency Composed type representation for type CustomFieldDefinitionConfigFieldsCurrency
    */
    private ?CustomFieldDefinitionConfigFieldsCurrency $customFieldDefinitionConfigFieldsCurrency = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsDate|null $customFieldDefinitionConfigFieldsDate Composed type representation for type CustomFieldDefinitionConfigFieldsDate
    */
    private ?CustomFieldDefinitionConfigFieldsDate $customFieldDefinitionConfigFieldsDate = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsFile|null $customFieldDefinitionConfigFieldsFile Composed type representation for type CustomFieldDefinitionConfigFieldsFile
    */
    private ?CustomFieldDefinitionConfigFieldsFile $customFieldDefinitionConfigFieldsFile = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsGroup|null $customFieldDefinitionConfigFieldsGroup Composed type representation for type CustomFieldDefinitionConfigFieldsGroup
    */
    private ?CustomFieldDefinitionConfigFieldsGroup $customFieldDefinitionConfigFieldsGroup = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsJson|null $customFieldDefinitionConfigFieldsJson Composed type representation for type CustomFieldDefinitionConfigFieldsJson
    */
    private ?CustomFieldDefinitionConfigFieldsJson $customFieldDefinitionConfigFieldsJson = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields|null $customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields
    */
    private ?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields $customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsLongText|null $customFieldDefinitionConfigFieldsLongText Composed type representation for type CustomFieldDefinitionConfigFieldsLongText
    */
    private ?CustomFieldDefinitionConfigFieldsLongText $customFieldDefinitionConfigFieldsLongText = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsMultiSelect|null $customFieldDefinitionConfigFieldsMultiSelect Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect
    */
    private ?CustomFieldDefinitionConfigFieldsMultiSelect $customFieldDefinitionConfigFieldsMultiSelect = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsNumber|null $customFieldDefinitionConfigFieldsNumber Composed type representation for type CustomFieldDefinitionConfigFieldsNumber
    */
    private ?CustomFieldDefinitionConfigFieldsNumber $customFieldDefinitionConfigFieldsNumber = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsReference|null $customFieldDefinitionConfigFieldsReference Composed type representation for type CustomFieldDefinitionConfigFieldsReference
    */
    private ?CustomFieldDefinitionConfigFieldsReference $customFieldDefinitionConfigFieldsReference = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsSelect|null $customFieldDefinitionConfigFieldsSelect Composed type representation for type CustomFieldDefinitionConfigFieldsSelect
    */
    private ?CustomFieldDefinitionConfigFieldsSelect $customFieldDefinitionConfigFieldsSelect = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsText|null $customFieldDefinitionConfigFieldsText Composed type representation for type CustomFieldDefinitionConfigFieldsText
    */
    private ?CustomFieldDefinitionConfigFieldsText $customFieldDefinitionConfigFieldsText = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldGroupConfigForCustomFieldDefinitionConfig_fields
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldGroupConfigForCustomFieldDefinitionConfig_fields {
        $result = new CustomFieldGroupConfigForCustomFieldDefinitionConfig_fields();
        $result->setCustomFieldDefinitionConfigFieldsBoolean(new CustomFieldDefinitionConfigFieldsBoolean());
        $result->setCustomFieldDefinitionConfigFieldsCurrency(new CustomFieldDefinitionConfigFieldsCurrency());
        $result->setCustomFieldDefinitionConfigFieldsDate(new CustomFieldDefinitionConfigFieldsDate());
        $result->setCustomFieldDefinitionConfigFieldsFile(new CustomFieldDefinitionConfigFieldsFile());
        $result->setCustomFieldDefinitionConfigFieldsGroup(new CustomFieldDefinitionConfigFieldsGroup());
        $result->setCustomFieldDefinitionConfigFieldsJson(new CustomFieldDefinitionConfigFieldsJson());
        $result->setCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields(new CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields());
        $result->setCustomFieldDefinitionConfigFieldsLongText(new CustomFieldDefinitionConfigFieldsLongText());
        $result->setCustomFieldDefinitionConfigFieldsMultiSelect(new CustomFieldDefinitionConfigFieldsMultiSelect());
        $result->setCustomFieldDefinitionConfigFieldsNumber(new CustomFieldDefinitionConfigFieldsNumber());
        $result->setCustomFieldDefinitionConfigFieldsReference(new CustomFieldDefinitionConfigFieldsReference());
        $result->setCustomFieldDefinitionConfigFieldsSelect(new CustomFieldDefinitionConfigFieldsSelect());
        $result->setCustomFieldDefinitionConfigFieldsText(new CustomFieldDefinitionConfigFieldsText());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsBoolean property value. Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean
     * @return CustomFieldDefinitionConfigFieldsBoolean|null
    */
    public function getCustomFieldDefinitionConfigFieldsBoolean(): ?CustomFieldDefinitionConfigFieldsBoolean {
        return $this->customFieldDefinitionConfigFieldsBoolean;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsCurrency property value. Composed type representation for type CustomFieldDefinitionConfigFieldsCurrency
     * @return CustomFieldDefinitionConfigFieldsCurrency|null
    */
    public function getCustomFieldDefinitionConfigFieldsCurrency(): ?CustomFieldDefinitionConfigFieldsCurrency {
        return $this->customFieldDefinitionConfigFieldsCurrency;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsDate property value. Composed type representation for type CustomFieldDefinitionConfigFieldsDate
     * @return CustomFieldDefinitionConfigFieldsDate|null
    */
    public function getCustomFieldDefinitionConfigFieldsDate(): ?CustomFieldDefinitionConfigFieldsDate {
        return $this->customFieldDefinitionConfigFieldsDate;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsFile property value. Composed type representation for type CustomFieldDefinitionConfigFieldsFile
     * @return CustomFieldDefinitionConfigFieldsFile|null
    */
    public function getCustomFieldDefinitionConfigFieldsFile(): ?CustomFieldDefinitionConfigFieldsFile {
        return $this->customFieldDefinitionConfigFieldsFile;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsGroup property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroup
     * @return CustomFieldDefinitionConfigFieldsGroup|null
    */
    public function getCustomFieldDefinitionConfigFieldsGroup(): ?CustomFieldDefinitionConfigFieldsGroup {
        return $this->customFieldDefinitionConfigFieldsGroup;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsJson property value. Composed type representation for type CustomFieldDefinitionConfigFieldsJson
     * @return CustomFieldDefinitionConfigFieldsJson|null
    */
    public function getCustomFieldDefinitionConfigFieldsJson(): ?CustomFieldDefinitionConfigFieldsJson {
        return $this->customFieldDefinitionConfigFieldsJson;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields property value. Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields
     * @return CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields|null
    */
    public function getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields(): ?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields {
        return $this->customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsLongText property value. Composed type representation for type CustomFieldDefinitionConfigFieldsLongText
     * @return CustomFieldDefinitionConfigFieldsLongText|null
    */
    public function getCustomFieldDefinitionConfigFieldsLongText(): ?CustomFieldDefinitionConfigFieldsLongText {
        return $this->customFieldDefinitionConfigFieldsLongText;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsMultiSelect property value. Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect
     * @return CustomFieldDefinitionConfigFieldsMultiSelect|null
    */
    public function getCustomFieldDefinitionConfigFieldsMultiSelect(): ?CustomFieldDefinitionConfigFieldsMultiSelect {
        return $this->customFieldDefinitionConfigFieldsMultiSelect;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsNumber property value. Composed type representation for type CustomFieldDefinitionConfigFieldsNumber
     * @return CustomFieldDefinitionConfigFieldsNumber|null
    */
    public function getCustomFieldDefinitionConfigFieldsNumber(): ?CustomFieldDefinitionConfigFieldsNumber {
        return $this->customFieldDefinitionConfigFieldsNumber;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsReference property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference
     * @return CustomFieldDefinitionConfigFieldsReference|null
    */
    public function getCustomFieldDefinitionConfigFieldsReference(): ?CustomFieldDefinitionConfigFieldsReference {
        return $this->customFieldDefinitionConfigFieldsReference;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsSelect property value. Composed type representation for type CustomFieldDefinitionConfigFieldsSelect
     * @return CustomFieldDefinitionConfigFieldsSelect|null
    */
    public function getCustomFieldDefinitionConfigFieldsSelect(): ?CustomFieldDefinitionConfigFieldsSelect {
        return $this->customFieldDefinitionConfigFieldsSelect;
    }

    /**
     * Gets the CustomFieldDefinitionConfigFieldsText property value. Composed type representation for type CustomFieldDefinitionConfigFieldsText
     * @return CustomFieldDefinitionConfigFieldsText|null
    */
    public function getCustomFieldDefinitionConfigFieldsText(): ?CustomFieldDefinitionConfigFieldsText {
        return $this->customFieldDefinitionConfigFieldsText;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionConfigFieldsBoolean() !== null || $this->getCustomFieldDefinitionConfigFieldsCurrency() !== null || $this->getCustomFieldDefinitionConfigFieldsDate() !== null || $this->getCustomFieldDefinitionConfigFieldsFile() !== null || $this->getCustomFieldDefinitionConfigFieldsGroup() !== null || $this->getCustomFieldDefinitionConfigFieldsJson() !== null || $this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields() !== null || $this->getCustomFieldDefinitionConfigFieldsLongText() !== null || $this->getCustomFieldDefinitionConfigFieldsMultiSelect() !== null || $this->getCustomFieldDefinitionConfigFieldsNumber() !== null || $this->getCustomFieldDefinitionConfigFieldsReference() !== null || $this->getCustomFieldDefinitionConfigFieldsSelect() !== null || $this->getCustomFieldDefinitionConfigFieldsText() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionConfigFieldsBoolean(), $this->getCustomFieldDefinitionConfigFieldsCurrency(), $this->getCustomFieldDefinitionConfigFieldsDate(), $this->getCustomFieldDefinitionConfigFieldsFile(), $this->getCustomFieldDefinitionConfigFieldsGroup(), $this->getCustomFieldDefinitionConfigFieldsJson(), $this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields(), $this->getCustomFieldDefinitionConfigFieldsLongText(), $this->getCustomFieldDefinitionConfigFieldsMultiSelect(), $this->getCustomFieldDefinitionConfigFieldsNumber(), $this->getCustomFieldDefinitionConfigFieldsReference(), $this->getCustomFieldDefinitionConfigFieldsSelect(), $this->getCustomFieldDefinitionConfigFieldsText());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionConfigFieldsBoolean(), $this->getCustomFieldDefinitionConfigFieldsCurrency(), $this->getCustomFieldDefinitionConfigFieldsDate(), $this->getCustomFieldDefinitionConfigFieldsFile(), $this->getCustomFieldDefinitionConfigFieldsGroup(), $this->getCustomFieldDefinitionConfigFieldsJson(), $this->getCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields(), $this->getCustomFieldDefinitionConfigFieldsLongText(), $this->getCustomFieldDefinitionConfigFieldsMultiSelect(), $this->getCustomFieldDefinitionConfigFieldsNumber(), $this->getCustomFieldDefinitionConfigFieldsReference(), $this->getCustomFieldDefinitionConfigFieldsSelect(), $this->getCustomFieldDefinitionConfigFieldsText());
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsBoolean property value. Composed type representation for type CustomFieldDefinitionConfigFieldsBoolean
     * @param CustomFieldDefinitionConfigFieldsBoolean|null $value Value to set for the CustomFieldDefinitionConfigFieldsBoolean property.
    */
    public function setCustomFieldDefinitionConfigFieldsBoolean(?CustomFieldDefinitionConfigFieldsBoolean $value): void {
        $this->customFieldDefinitionConfigFieldsBoolean = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsCurrency property value. Composed type representation for type CustomFieldDefinitionConfigFieldsCurrency
     * @param CustomFieldDefinitionConfigFieldsCurrency|null $value Value to set for the CustomFieldDefinitionConfigFieldsCurrency property.
    */
    public function setCustomFieldDefinitionConfigFieldsCurrency(?CustomFieldDefinitionConfigFieldsCurrency $value): void {
        $this->customFieldDefinitionConfigFieldsCurrency = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsDate property value. Composed type representation for type CustomFieldDefinitionConfigFieldsDate
     * @param CustomFieldDefinitionConfigFieldsDate|null $value Value to set for the CustomFieldDefinitionConfigFieldsDate property.
    */
    public function setCustomFieldDefinitionConfigFieldsDate(?CustomFieldDefinitionConfigFieldsDate $value): void {
        $this->customFieldDefinitionConfigFieldsDate = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsFile property value. Composed type representation for type CustomFieldDefinitionConfigFieldsFile
     * @param CustomFieldDefinitionConfigFieldsFile|null $value Value to set for the CustomFieldDefinitionConfigFieldsFile property.
    */
    public function setCustomFieldDefinitionConfigFieldsFile(?CustomFieldDefinitionConfigFieldsFile $value): void {
        $this->customFieldDefinitionConfigFieldsFile = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsGroup property value. Composed type representation for type CustomFieldDefinitionConfigFieldsGroup
     * @param CustomFieldDefinitionConfigFieldsGroup|null $value Value to set for the CustomFieldDefinitionConfigFieldsGroup property.
    */
    public function setCustomFieldDefinitionConfigFieldsGroup(?CustomFieldDefinitionConfigFieldsGroup $value): void {
        $this->customFieldDefinitionConfigFieldsGroup = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsJson property value. Composed type representation for type CustomFieldDefinitionConfigFieldsJson
     * @param CustomFieldDefinitionConfigFieldsJson|null $value Value to set for the CustomFieldDefinitionConfigFieldsJson property.
    */
    public function setCustomFieldDefinitionConfigFieldsJson(?CustomFieldDefinitionConfigFieldsJson $value): void {
        $this->customFieldDefinitionConfigFieldsJson = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields property value. Composed type representation for type CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields
     * @param CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields|null $value Value to set for the CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields property.
    */
    public function setCustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields(?CustomFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields $value): void {
        $this->customFieldDefinitionConfigFieldsListForCustomFieldDefinitionConfigFields = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsLongText property value. Composed type representation for type CustomFieldDefinitionConfigFieldsLongText
     * @param CustomFieldDefinitionConfigFieldsLongText|null $value Value to set for the CustomFieldDefinitionConfigFieldsLongText property.
    */
    public function setCustomFieldDefinitionConfigFieldsLongText(?CustomFieldDefinitionConfigFieldsLongText $value): void {
        $this->customFieldDefinitionConfigFieldsLongText = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsMultiSelect property value. Composed type representation for type CustomFieldDefinitionConfigFieldsMultiSelect
     * @param CustomFieldDefinitionConfigFieldsMultiSelect|null $value Value to set for the CustomFieldDefinitionConfigFieldsMultiSelect property.
    */
    public function setCustomFieldDefinitionConfigFieldsMultiSelect(?CustomFieldDefinitionConfigFieldsMultiSelect $value): void {
        $this->customFieldDefinitionConfigFieldsMultiSelect = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsNumber property value. Composed type representation for type CustomFieldDefinitionConfigFieldsNumber
     * @param CustomFieldDefinitionConfigFieldsNumber|null $value Value to set for the CustomFieldDefinitionConfigFieldsNumber property.
    */
    public function setCustomFieldDefinitionConfigFieldsNumber(?CustomFieldDefinitionConfigFieldsNumber $value): void {
        $this->customFieldDefinitionConfigFieldsNumber = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsReference property value. Composed type representation for type CustomFieldDefinitionConfigFieldsReference
     * @param CustomFieldDefinitionConfigFieldsReference|null $value Value to set for the CustomFieldDefinitionConfigFieldsReference property.
    */
    public function setCustomFieldDefinitionConfigFieldsReference(?CustomFieldDefinitionConfigFieldsReference $value): void {
        $this->customFieldDefinitionConfigFieldsReference = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsSelect property value. Composed type representation for type CustomFieldDefinitionConfigFieldsSelect
     * @param CustomFieldDefinitionConfigFieldsSelect|null $value Value to set for the CustomFieldDefinitionConfigFieldsSelect property.
    */
    public function setCustomFieldDefinitionConfigFieldsSelect(?CustomFieldDefinitionConfigFieldsSelect $value): void {
        $this->customFieldDefinitionConfigFieldsSelect = $value;
    }

    /**
     * Sets the CustomFieldDefinitionConfigFieldsText property value. Composed type representation for type CustomFieldDefinitionConfigFieldsText
     * @param CustomFieldDefinitionConfigFieldsText|null $value Value to set for the CustomFieldDefinitionConfigFieldsText property.
    */
    public function setCustomFieldDefinitionConfigFieldsText(?CustomFieldDefinitionConfigFieldsText $value): void {
        $this->customFieldDefinitionConfigFieldsText = $value;
    }

}
