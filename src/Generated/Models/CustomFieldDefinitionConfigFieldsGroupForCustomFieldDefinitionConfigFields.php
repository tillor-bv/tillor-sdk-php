<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $apiOnly The apiOnly property
    */
    private ?bool $apiOnly = null;
    
    /**
     * @var bool|null $apiOnlyReadOnly The apiOnlyReadOnly property
    */
    private ?bool $apiOnlyReadOnly = null;
    
    /**
     * @var CustomFieldGroupConfig|null $config The config property
    */
    private ?CustomFieldGroupConfig $config = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $encrypted The encrypted property
    */
    private ?bool $encrypted = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_layout|null $layout The layout property
    */
    private ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_layout $layout = null;
    
    /**
     * @var bool|null $required The required property
    */
    private ?bool $required = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_requiredWhen|null $requiredWhen The requiredWhen property
    */
    private ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_requiredWhen $requiredWhen = null;
    
    /**
     * @var array<CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rules>|null $rules The rules property
    */
    private ?array $rules = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_visibleWhen|null $visibleWhen The visibleWhen property
    */
    private ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_visibleWhen $visibleWhen = null;
    
    /**
     * Instantiates a new CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields {
        return new CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the apiOnly property value. The apiOnly property
     * @return bool|null
    */
    public function getApiOnly(): ?bool {
        return $this->apiOnly;
    }

    /**
     * Gets the apiOnlyReadOnly property value. The apiOnlyReadOnly property
     * @return bool|null
    */
    public function getApiOnlyReadOnly(): ?bool {
        return $this->apiOnlyReadOnly;
    }

    /**
     * Gets the config property value. The config property
     * @return CustomFieldGroupConfig|null
    */
    public function getConfig(): ?CustomFieldGroupConfig {
        return $this->config;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the encrypted property value. The encrypted property
     * @return bool|null
    */
    public function getEncrypted(): ?bool {
        return $this->encrypted;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'apiOnly' => fn(ParseNode $n) => $o->setApiOnly($n->getBooleanValue()),
            'apiOnlyReadOnly' => fn(ParseNode $n) => $o->setApiOnlyReadOnly($n->getBooleanValue()),
            'config' => fn(ParseNode $n) => $o->setConfig($n->getObjectValue([CustomFieldGroupConfig::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'encrypted' => fn(ParseNode $n) => $o->setEncrypted($n->getBooleanValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'layout' => fn(ParseNode $n) => $o->setLayout($n->getObjectValue([CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_layout::class, 'createFromDiscriminatorValue'])),
            'required' => fn(ParseNode $n) => $o->setRequired($n->getBooleanValue()),
            'requiredWhen' => fn(ParseNode $n) => $o->setRequiredWhen($n->getObjectValue([CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_requiredWhen::class, 'createFromDiscriminatorValue'])),
            'rules' => fn(ParseNode $n) => $o->setRules($n->getCollectionOfObjectValues([CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rules::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'visibleWhen' => fn(ParseNode $n) => $o->setVisibleWhen($n->getObjectValue([CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_visibleWhen::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the layout property value. The layout property
     * @return CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_layout|null
    */
    public function getLayout(): ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_layout {
        return $this->layout;
    }

    /**
     * Gets the required property value. The required property
     * @return bool|null
    */
    public function getRequired(): ?bool {
        return $this->required;
    }

    /**
     * Gets the requiredWhen property value. The requiredWhen property
     * @return CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_requiredWhen|null
    */
    public function getRequiredWhen(): ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_requiredWhen {
        return $this->requiredWhen;
    }

    /**
     * Gets the rules property value. The rules property
     * @return array<CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rules>|null
    */
    public function getRules(): ?array {
        return $this->rules;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Gets the visibleWhen property value. The visibleWhen property
     * @return CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_visibleWhen|null
    */
    public function getVisibleWhen(): ?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_visibleWhen {
        return $this->visibleWhen;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('apiOnly', $this->getApiOnly());
        $writer->writeBooleanValue('apiOnlyReadOnly', $this->getApiOnlyReadOnly());
        $writer->writeObjectValue('config', $this->getConfig());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('encrypted', $this->getEncrypted());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeObjectValue('layout', $this->getLayout());
        $writer->writeBooleanValue('required', $this->getRequired());
        $writer->writeObjectValue('requiredWhen', $this->getRequiredWhen());
        $writer->writeCollectionOfObjectValues('rules', $this->getRules());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeObjectValue('visibleWhen', $this->getVisibleWhen());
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
     * Sets the apiOnly property value. The apiOnly property
     * @param bool|null $value Value to set for the apiOnly property.
    */
    public function setApiOnly(?bool $value): void {
        $this->apiOnly = $value;
    }

    /**
     * Sets the apiOnlyReadOnly property value. The apiOnlyReadOnly property
     * @param bool|null $value Value to set for the apiOnlyReadOnly property.
    */
    public function setApiOnlyReadOnly(?bool $value): void {
        $this->apiOnlyReadOnly = $value;
    }

    /**
     * Sets the config property value. The config property
     * @param CustomFieldGroupConfig|null $value Value to set for the config property.
    */
    public function setConfig(?CustomFieldGroupConfig $value): void {
        $this->config = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the encrypted property value. The encrypted property
     * @param bool|null $value Value to set for the encrypted property.
    */
    public function setEncrypted(?bool $value): void {
        $this->encrypted = $value;
    }

    /**
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the layout property value. The layout property
     * @param CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_layout|null $value Value to set for the layout property.
    */
    public function setLayout(?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_layout $value): void {
        $this->layout = $value;
    }

    /**
     * Sets the required property value. The required property
     * @param bool|null $value Value to set for the required property.
    */
    public function setRequired(?bool $value): void {
        $this->required = $value;
    }

    /**
     * Sets the requiredWhen property value. The requiredWhen property
     * @param CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_requiredWhen|null $value Value to set for the requiredWhen property.
    */
    public function setRequiredWhen(?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_requiredWhen $value): void {
        $this->requiredWhen = $value;
    }

    /**
     * Sets the rules property value. The rules property
     * @param array<CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_rules>|null $value Value to set for the rules property.
    */
    public function setRules(?array $value): void {
        $this->rules = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

    /**
     * Sets the visibleWhen property value. The visibleWhen property
     * @param CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_visibleWhen|null $value Value to set for the visibleWhen property.
    */
    public function setVisibleWhen(?CustomFieldDefinitionConfigFieldsGroupForCustomFieldDefinitionConfigFields_visibleWhen $value): void {
        $this->visibleWhen = $value;
    }

}
