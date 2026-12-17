<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DefinitionsPatchRequestBody_definitionMember9_config implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember9_config_display|null $display The display property
    */
    private ?DefinitionsPatchRequestBody_definitionMember9_config_display $display = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var string|null $filter The filter property
    */
    private ?string $filter = null;
    
    /**
     * @var int|null $maxSelected The maxSelected property
    */
    private ?int $maxSelected = null;
    
    /**
     * @var int|null $minSelected The minSelected property
    */
    private ?int $minSelected = null;
    
    /**
     * @var bool|null $multiple The multiple property
    */
    private ?bool $multiple = null;
    
    /**
     * @var string|null $placeholder The placeholder property
    */
    private ?string $placeholder = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember9_config_scope|null $scope The scope property
    */
    private ?DefinitionsPatchRequestBody_definitionMember9_config_scope $scope = null;
    
    /**
     * @var DefinitionsPatchRequestBody_definitionMember9_config_target|null $target The target property
    */
    private ?DefinitionsPatchRequestBody_definitionMember9_config_target $target = null;
    
    /**
     * Instantiates a new DefinitionsPatchRequestBody_definitionMember9_config and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DefinitionsPatchRequestBody_definitionMember9_config
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DefinitionsPatchRequestBody_definitionMember9_config {
        return new DefinitionsPatchRequestBody_definitionMember9_config();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the display property value. The display property
     * @return DefinitionsPatchRequestBody_definitionMember9_config_display|null
    */
    public function getDisplay(): ?DefinitionsPatchRequestBody_definitionMember9_config_display {
        return $this->display;
    }

    /**
     * Gets the errorMessage property value. The errorMessage property
     * @return string|null
    */
    public function getErrorMessage(): ?string {
        return $this->errorMessage;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'display' => fn(ParseNode $n) => $o->setDisplay($n->getEnumValue(DefinitionsPatchRequestBody_definitionMember9_config_display::class)),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'filter' => fn(ParseNode $n) => $o->setFilter($n->getStringValue()),
            'maxSelected' => fn(ParseNode $n) => $o->setMaxSelected($n->getIntegerValue()),
            'minSelected' => fn(ParseNode $n) => $o->setMinSelected($n->getIntegerValue()),
            'multiple' => fn(ParseNode $n) => $o->setMultiple($n->getBooleanValue()),
            'placeholder' => fn(ParseNode $n) => $o->setPlaceholder($n->getStringValue()),
            'scope' => fn(ParseNode $n) => $o->setScope($n->getEnumValue(DefinitionsPatchRequestBody_definitionMember9_config_scope::class)),
            'target' => fn(ParseNode $n) => $o->setTarget($n->getEnumValue(DefinitionsPatchRequestBody_definitionMember9_config_target::class)),
        ];
    }

    /**
     * Gets the filter property value. The filter property
     * @return string|null
    */
    public function getFilter(): ?string {
        return $this->filter;
    }

    /**
     * Gets the maxSelected property value. The maxSelected property
     * @return int|null
    */
    public function getMaxSelected(): ?int {
        return $this->maxSelected;
    }

    /**
     * Gets the minSelected property value. The minSelected property
     * @return int|null
    */
    public function getMinSelected(): ?int {
        return $this->minSelected;
    }

    /**
     * Gets the multiple property value. The multiple property
     * @return bool|null
    */
    public function getMultiple(): ?bool {
        return $this->multiple;
    }

    /**
     * Gets the placeholder property value. The placeholder property
     * @return string|null
    */
    public function getPlaceholder(): ?string {
        return $this->placeholder;
    }

    /**
     * Gets the scope property value. The scope property
     * @return DefinitionsPatchRequestBody_definitionMember9_config_scope|null
    */
    public function getScope(): ?DefinitionsPatchRequestBody_definitionMember9_config_scope {
        return $this->scope;
    }

    /**
     * Gets the target property value. The target property
     * @return DefinitionsPatchRequestBody_definitionMember9_config_target|null
    */
    public function getTarget(): ?DefinitionsPatchRequestBody_definitionMember9_config_target {
        return $this->target;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('display', $this->getDisplay());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('filter', $this->getFilter());
        $writer->writeIntegerValue('maxSelected', $this->getMaxSelected());
        $writer->writeIntegerValue('minSelected', $this->getMinSelected());
        $writer->writeBooleanValue('multiple', $this->getMultiple());
        $writer->writeStringValue('placeholder', $this->getPlaceholder());
        $writer->writeEnumValue('scope', $this->getScope());
        $writer->writeEnumValue('target', $this->getTarget());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the display property value. The display property
     * @param DefinitionsPatchRequestBody_definitionMember9_config_display|null $value Value to set for the display property.
    */
    public function setDisplay(?DefinitionsPatchRequestBody_definitionMember9_config_display $value): void {
        $this->display = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the filter property value. The filter property
     * @param string|null $value Value to set for the filter property.
    */
    public function setFilter(?string $value): void {
        $this->filter = $value;
    }

    /**
     * Sets the maxSelected property value. The maxSelected property
     * @param int|null $value Value to set for the maxSelected property.
    */
    public function setMaxSelected(?int $value): void {
        $this->maxSelected = $value;
    }

    /**
     * Sets the minSelected property value. The minSelected property
     * @param int|null $value Value to set for the minSelected property.
    */
    public function setMinSelected(?int $value): void {
        $this->minSelected = $value;
    }

    /**
     * Sets the multiple property value. The multiple property
     * @param bool|null $value Value to set for the multiple property.
    */
    public function setMultiple(?bool $value): void {
        $this->multiple = $value;
    }

    /**
     * Sets the placeholder property value. The placeholder property
     * @param string|null $value Value to set for the placeholder property.
    */
    public function setPlaceholder(?string $value): void {
        $this->placeholder = $value;
    }

    /**
     * Sets the scope property value. The scope property
     * @param DefinitionsPatchRequestBody_definitionMember9_config_scope|null $value Value to set for the scope property.
    */
    public function setScope(?DefinitionsPatchRequestBody_definitionMember9_config_scope $value): void {
        $this->scope = $value;
    }

    /**
     * Sets the target property value. The target property
     * @param DefinitionsPatchRequestBody_definitionMember9_config_target|null $value Value to set for the target property.
    */
    public function setTarget(?DefinitionsPatchRequestBody_definitionMember9_config_target $value): void {
        $this->target = $value;
    }

}
