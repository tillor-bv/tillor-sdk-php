<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\CustomFieldDefinitionBoolean;
use Tillor\Generated\Models\CustomFieldDefinitionCurrency;
use Tillor\Generated\Models\CustomFieldDefinitionDate;
use Tillor\Generated\Models\CustomFieldDefinitionFile;
use Tillor\Generated\Models\CustomFieldDefinitionGroup;
use Tillor\Generated\Models\CustomFieldDefinitionJson;
use Tillor\Generated\Models\CustomFieldDefinitionList;
use Tillor\Generated\Models\CustomFieldDefinitionLongText;
use Tillor\Generated\Models\CustomFieldDefinitionMultiSelect;
use Tillor\Generated\Models\CustomFieldDefinitionNumber;
use Tillor\Generated\Models\CustomFieldDefinitionReference;
use Tillor\Generated\Models\CustomFieldDefinitionSelect;
use Tillor\Generated\Models\CustomFieldDefinitionText;

/**
 * Composed type wrapper for classes CustomFieldDefinitionBoolean, CustomFieldDefinitionCurrency, CustomFieldDefinitionDate, CustomFieldDefinitionFile, CustomFieldDefinitionGroup, CustomFieldDefinitionJson, CustomFieldDefinitionList, CustomFieldDefinitionLongText, CustomFieldDefinitionMultiSelect, CustomFieldDefinitionNumber, CustomFieldDefinitionReference, CustomFieldDefinitionSelect, CustomFieldDefinitionText
*/
class DefinitionsPatchResponse implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CustomFieldDefinitionBoolean|null $customFieldDefinitionBoolean Composed type representation for type CustomFieldDefinitionBoolean
    */
    private ?CustomFieldDefinitionBoolean $customFieldDefinitionBoolean = null;
    
    /**
     * @var CustomFieldDefinitionCurrency|null $customFieldDefinitionCurrency Composed type representation for type CustomFieldDefinitionCurrency
    */
    private ?CustomFieldDefinitionCurrency $customFieldDefinitionCurrency = null;
    
    /**
     * @var CustomFieldDefinitionDate|null $customFieldDefinitionDate Composed type representation for type CustomFieldDefinitionDate
    */
    private ?CustomFieldDefinitionDate $customFieldDefinitionDate = null;
    
    /**
     * @var CustomFieldDefinitionFile|null $customFieldDefinitionFile Composed type representation for type CustomFieldDefinitionFile
    */
    private ?CustomFieldDefinitionFile $customFieldDefinitionFile = null;
    
    /**
     * @var CustomFieldDefinitionGroup|null $customFieldDefinitionGroup Composed type representation for type CustomFieldDefinitionGroup
    */
    private ?CustomFieldDefinitionGroup $customFieldDefinitionGroup = null;
    
    /**
     * @var CustomFieldDefinitionJson|null $customFieldDefinitionJson Composed type representation for type CustomFieldDefinitionJson
    */
    private ?CustomFieldDefinitionJson $customFieldDefinitionJson = null;
    
    /**
     * @var CustomFieldDefinitionList|null $customFieldDefinitionList Composed type representation for type CustomFieldDefinitionList
    */
    private ?CustomFieldDefinitionList $customFieldDefinitionList = null;
    
    /**
     * @var CustomFieldDefinitionLongText|null $customFieldDefinitionLongText Composed type representation for type CustomFieldDefinitionLongText
    */
    private ?CustomFieldDefinitionLongText $customFieldDefinitionLongText = null;
    
    /**
     * @var CustomFieldDefinitionMultiSelect|null $customFieldDefinitionMultiSelect Composed type representation for type CustomFieldDefinitionMultiSelect
    */
    private ?CustomFieldDefinitionMultiSelect $customFieldDefinitionMultiSelect = null;
    
    /**
     * @var CustomFieldDefinitionNumber|null $customFieldDefinitionNumber Composed type representation for type CustomFieldDefinitionNumber
    */
    private ?CustomFieldDefinitionNumber $customFieldDefinitionNumber = null;
    
    /**
     * @var CustomFieldDefinitionReference|null $customFieldDefinitionReference Composed type representation for type CustomFieldDefinitionReference
    */
    private ?CustomFieldDefinitionReference $customFieldDefinitionReference = null;
    
    /**
     * @var CustomFieldDefinitionSelect|null $customFieldDefinitionSelect Composed type representation for type CustomFieldDefinitionSelect
    */
    private ?CustomFieldDefinitionSelect $customFieldDefinitionSelect = null;
    
    /**
     * @var CustomFieldDefinitionText|null $customFieldDefinitionText Composed type representation for type CustomFieldDefinitionText
    */
    private ?CustomFieldDefinitionText $customFieldDefinitionText = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchResponse {
        $result = new DefinitionsPatchResponse();
        $result->setCustomFieldDefinitionBoolean(new CustomFieldDefinitionBoolean());
        $result->setCustomFieldDefinitionCurrency(new CustomFieldDefinitionCurrency());
        $result->setCustomFieldDefinitionDate(new CustomFieldDefinitionDate());
        $result->setCustomFieldDefinitionFile(new CustomFieldDefinitionFile());
        $result->setCustomFieldDefinitionGroup(new CustomFieldDefinitionGroup());
        $result->setCustomFieldDefinitionJson(new CustomFieldDefinitionJson());
        $result->setCustomFieldDefinitionList(new CustomFieldDefinitionList());
        $result->setCustomFieldDefinitionLongText(new CustomFieldDefinitionLongText());
        $result->setCustomFieldDefinitionMultiSelect(new CustomFieldDefinitionMultiSelect());
        $result->setCustomFieldDefinitionNumber(new CustomFieldDefinitionNumber());
        $result->setCustomFieldDefinitionReference(new CustomFieldDefinitionReference());
        $result->setCustomFieldDefinitionSelect(new CustomFieldDefinitionSelect());
        $result->setCustomFieldDefinitionText(new CustomFieldDefinitionText());
        return $result;
    }

    /**
     * Gets the CustomFieldDefinitionBoolean property value. Composed type representation for type CustomFieldDefinitionBoolean
     * @return CustomFieldDefinitionBoolean|null
    */
    public function getCustomFieldDefinitionBoolean(): ?CustomFieldDefinitionBoolean {
        return $this->customFieldDefinitionBoolean;
    }

    /**
     * Gets the CustomFieldDefinitionCurrency property value. Composed type representation for type CustomFieldDefinitionCurrency
     * @return CustomFieldDefinitionCurrency|null
    */
    public function getCustomFieldDefinitionCurrency(): ?CustomFieldDefinitionCurrency {
        return $this->customFieldDefinitionCurrency;
    }

    /**
     * Gets the CustomFieldDefinitionDate property value. Composed type representation for type CustomFieldDefinitionDate
     * @return CustomFieldDefinitionDate|null
    */
    public function getCustomFieldDefinitionDate(): ?CustomFieldDefinitionDate {
        return $this->customFieldDefinitionDate;
    }

    /**
     * Gets the CustomFieldDefinitionFile property value. Composed type representation for type CustomFieldDefinitionFile
     * @return CustomFieldDefinitionFile|null
    */
    public function getCustomFieldDefinitionFile(): ?CustomFieldDefinitionFile {
        return $this->customFieldDefinitionFile;
    }

    /**
     * Gets the CustomFieldDefinitionGroup property value. Composed type representation for type CustomFieldDefinitionGroup
     * @return CustomFieldDefinitionGroup|null
    */
    public function getCustomFieldDefinitionGroup(): ?CustomFieldDefinitionGroup {
        return $this->customFieldDefinitionGroup;
    }

    /**
     * Gets the CustomFieldDefinitionJson property value. Composed type representation for type CustomFieldDefinitionJson
     * @return CustomFieldDefinitionJson|null
    */
    public function getCustomFieldDefinitionJson(): ?CustomFieldDefinitionJson {
        return $this->customFieldDefinitionJson;
    }

    /**
     * Gets the CustomFieldDefinitionList property value. Composed type representation for type CustomFieldDefinitionList
     * @return CustomFieldDefinitionList|null
    */
    public function getCustomFieldDefinitionList(): ?CustomFieldDefinitionList {
        return $this->customFieldDefinitionList;
    }

    /**
     * Gets the CustomFieldDefinitionLongText property value. Composed type representation for type CustomFieldDefinitionLongText
     * @return CustomFieldDefinitionLongText|null
    */
    public function getCustomFieldDefinitionLongText(): ?CustomFieldDefinitionLongText {
        return $this->customFieldDefinitionLongText;
    }

    /**
     * Gets the CustomFieldDefinitionMultiSelect property value. Composed type representation for type CustomFieldDefinitionMultiSelect
     * @return CustomFieldDefinitionMultiSelect|null
    */
    public function getCustomFieldDefinitionMultiSelect(): ?CustomFieldDefinitionMultiSelect {
        return $this->customFieldDefinitionMultiSelect;
    }

    /**
     * Gets the CustomFieldDefinitionNumber property value. Composed type representation for type CustomFieldDefinitionNumber
     * @return CustomFieldDefinitionNumber|null
    */
    public function getCustomFieldDefinitionNumber(): ?CustomFieldDefinitionNumber {
        return $this->customFieldDefinitionNumber;
    }

    /**
     * Gets the CustomFieldDefinitionReference property value. Composed type representation for type CustomFieldDefinitionReference
     * @return CustomFieldDefinitionReference|null
    */
    public function getCustomFieldDefinitionReference(): ?CustomFieldDefinitionReference {
        return $this->customFieldDefinitionReference;
    }

    /**
     * Gets the CustomFieldDefinitionSelect property value. Composed type representation for type CustomFieldDefinitionSelect
     * @return CustomFieldDefinitionSelect|null
    */
    public function getCustomFieldDefinitionSelect(): ?CustomFieldDefinitionSelect {
        return $this->customFieldDefinitionSelect;
    }

    /**
     * Gets the CustomFieldDefinitionText property value. Composed type representation for type CustomFieldDefinitionText
     * @return CustomFieldDefinitionText|null
    */
    public function getCustomFieldDefinitionText(): ?CustomFieldDefinitionText {
        return $this->customFieldDefinitionText;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCustomFieldDefinitionBoolean() !== null || $this->getCustomFieldDefinitionCurrency() !== null || $this->getCustomFieldDefinitionDate() !== null || $this->getCustomFieldDefinitionFile() !== null || $this->getCustomFieldDefinitionGroup() !== null || $this->getCustomFieldDefinitionJson() !== null || $this->getCustomFieldDefinitionList() !== null || $this->getCustomFieldDefinitionLongText() !== null || $this->getCustomFieldDefinitionMultiSelect() !== null || $this->getCustomFieldDefinitionNumber() !== null || $this->getCustomFieldDefinitionReference() !== null || $this->getCustomFieldDefinitionSelect() !== null || $this->getCustomFieldDefinitionText() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCustomFieldDefinitionBoolean(), $this->getCustomFieldDefinitionCurrency(), $this->getCustomFieldDefinitionDate(), $this->getCustomFieldDefinitionFile(), $this->getCustomFieldDefinitionGroup(), $this->getCustomFieldDefinitionJson(), $this->getCustomFieldDefinitionList(), $this->getCustomFieldDefinitionLongText(), $this->getCustomFieldDefinitionMultiSelect(), $this->getCustomFieldDefinitionNumber(), $this->getCustomFieldDefinitionReference(), $this->getCustomFieldDefinitionSelect(), $this->getCustomFieldDefinitionText());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCustomFieldDefinitionBoolean(), $this->getCustomFieldDefinitionCurrency(), $this->getCustomFieldDefinitionDate(), $this->getCustomFieldDefinitionFile(), $this->getCustomFieldDefinitionGroup(), $this->getCustomFieldDefinitionJson(), $this->getCustomFieldDefinitionList(), $this->getCustomFieldDefinitionLongText(), $this->getCustomFieldDefinitionMultiSelect(), $this->getCustomFieldDefinitionNumber(), $this->getCustomFieldDefinitionReference(), $this->getCustomFieldDefinitionSelect(), $this->getCustomFieldDefinitionText());
    }

    /**
     * Sets the CustomFieldDefinitionBoolean property value. Composed type representation for type CustomFieldDefinitionBoolean
     * @param CustomFieldDefinitionBoolean|null $value Value to set for the CustomFieldDefinitionBoolean property.
    */
    public function setCustomFieldDefinitionBoolean(?CustomFieldDefinitionBoolean $value): void {
        $this->customFieldDefinitionBoolean = $value;
    }

    /**
     * Sets the CustomFieldDefinitionCurrency property value. Composed type representation for type CustomFieldDefinitionCurrency
     * @param CustomFieldDefinitionCurrency|null $value Value to set for the CustomFieldDefinitionCurrency property.
    */
    public function setCustomFieldDefinitionCurrency(?CustomFieldDefinitionCurrency $value): void {
        $this->customFieldDefinitionCurrency = $value;
    }

    /**
     * Sets the CustomFieldDefinitionDate property value. Composed type representation for type CustomFieldDefinitionDate
     * @param CustomFieldDefinitionDate|null $value Value to set for the CustomFieldDefinitionDate property.
    */
    public function setCustomFieldDefinitionDate(?CustomFieldDefinitionDate $value): void {
        $this->customFieldDefinitionDate = $value;
    }

    /**
     * Sets the CustomFieldDefinitionFile property value. Composed type representation for type CustomFieldDefinitionFile
     * @param CustomFieldDefinitionFile|null $value Value to set for the CustomFieldDefinitionFile property.
    */
    public function setCustomFieldDefinitionFile(?CustomFieldDefinitionFile $value): void {
        $this->customFieldDefinitionFile = $value;
    }

    /**
     * Sets the CustomFieldDefinitionGroup property value. Composed type representation for type CustomFieldDefinitionGroup
     * @param CustomFieldDefinitionGroup|null $value Value to set for the CustomFieldDefinitionGroup property.
    */
    public function setCustomFieldDefinitionGroup(?CustomFieldDefinitionGroup $value): void {
        $this->customFieldDefinitionGroup = $value;
    }

    /**
     * Sets the CustomFieldDefinitionJson property value. Composed type representation for type CustomFieldDefinitionJson
     * @param CustomFieldDefinitionJson|null $value Value to set for the CustomFieldDefinitionJson property.
    */
    public function setCustomFieldDefinitionJson(?CustomFieldDefinitionJson $value): void {
        $this->customFieldDefinitionJson = $value;
    }

    /**
     * Sets the CustomFieldDefinitionList property value. Composed type representation for type CustomFieldDefinitionList
     * @param CustomFieldDefinitionList|null $value Value to set for the CustomFieldDefinitionList property.
    */
    public function setCustomFieldDefinitionList(?CustomFieldDefinitionList $value): void {
        $this->customFieldDefinitionList = $value;
    }

    /**
     * Sets the CustomFieldDefinitionLongText property value. Composed type representation for type CustomFieldDefinitionLongText
     * @param CustomFieldDefinitionLongText|null $value Value to set for the CustomFieldDefinitionLongText property.
    */
    public function setCustomFieldDefinitionLongText(?CustomFieldDefinitionLongText $value): void {
        $this->customFieldDefinitionLongText = $value;
    }

    /**
     * Sets the CustomFieldDefinitionMultiSelect property value. Composed type representation for type CustomFieldDefinitionMultiSelect
     * @param CustomFieldDefinitionMultiSelect|null $value Value to set for the CustomFieldDefinitionMultiSelect property.
    */
    public function setCustomFieldDefinitionMultiSelect(?CustomFieldDefinitionMultiSelect $value): void {
        $this->customFieldDefinitionMultiSelect = $value;
    }

    /**
     * Sets the CustomFieldDefinitionNumber property value. Composed type representation for type CustomFieldDefinitionNumber
     * @param CustomFieldDefinitionNumber|null $value Value to set for the CustomFieldDefinitionNumber property.
    */
    public function setCustomFieldDefinitionNumber(?CustomFieldDefinitionNumber $value): void {
        $this->customFieldDefinitionNumber = $value;
    }

    /**
     * Sets the CustomFieldDefinitionReference property value. Composed type representation for type CustomFieldDefinitionReference
     * @param CustomFieldDefinitionReference|null $value Value to set for the CustomFieldDefinitionReference property.
    */
    public function setCustomFieldDefinitionReference(?CustomFieldDefinitionReference $value): void {
        $this->customFieldDefinitionReference = $value;
    }

    /**
     * Sets the CustomFieldDefinitionSelect property value. Composed type representation for type CustomFieldDefinitionSelect
     * @param CustomFieldDefinitionSelect|null $value Value to set for the CustomFieldDefinitionSelect property.
    */
    public function setCustomFieldDefinitionSelect(?CustomFieldDefinitionSelect $value): void {
        $this->customFieldDefinitionSelect = $value;
    }

    /**
     * Sets the CustomFieldDefinitionText property value. Composed type representation for type CustomFieldDefinitionText
     * @param CustomFieldDefinitionText|null $value Value to set for the CustomFieldDefinitionText property.
    */
    public function setCustomFieldDefinitionText(?CustomFieldDefinitionText $value): void {
        $this->customFieldDefinitionText = $value;
    }

}
