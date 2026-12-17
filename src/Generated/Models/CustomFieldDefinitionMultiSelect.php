<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CustomFieldDefinitionMultiSelect implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var CustomFieldDefinitionMultiSelect_config|null $config The config property
    */
    private ?CustomFieldDefinitionMultiSelect_config $config = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $editable The editable property
    */
    private ?bool $editable = null;
    
    /**
     * @var bool|null $encrypted The encrypted property
    */
    private ?bool $encrypted = null;
    
    /**
     * @var CustomFieldDefinitionMultiSelect_entity|null $entity The entity property
    */
    private ?CustomFieldDefinitionMultiSelect_entity $entity = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var CustomFieldDefinitionMultiSelect_layout|null $layout The layout property
    */
    private ?CustomFieldDefinitionMultiSelect_layout $layout = null;
    
    /**
     * @var float|null $position The position property
    */
    private ?float $position = null;
    
    /**
     * @var CustomFieldAccess|null $readAccess The readAccess property
    */
    private ?CustomFieldAccess $readAccess = null;
    
    /**
     * @var bool|null $required The required property
    */
    private ?bool $required = null;
    
    /**
     * @var CustomFieldDefinitionMultiSelect_requiredWhen|null $requiredWhen The requiredWhen property
    */
    private ?CustomFieldDefinitionMultiSelect_requiredWhen $requiredWhen = null;
    
    /**
     * @var array<CustomFieldDefinitionMultiSelect_rules>|null $rules The rules property
    */
    private ?array $rules = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var CustomFieldDefinitionMultiSelect_visibleWhen|null $visibleWhen The visibleWhen property
    */
    private ?CustomFieldDefinitionMultiSelect_visibleWhen $visibleWhen = null;
    
    /**
     * @var CustomFieldAccess|null $writeAccess The writeAccess property
    */
    private ?CustomFieldAccess $writeAccess = null;
    
    /**
     * Instantiates a new CustomFieldDefinitionMultiSelect and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomFieldDefinitionMultiSelect
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomFieldDefinitionMultiSelect {
        return new CustomFieldDefinitionMultiSelect();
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
     * @return CustomFieldDefinitionMultiSelect_config|null
    */
    public function getConfig(): ?CustomFieldDefinitionMultiSelect_config {
        return $this->config;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the editable property value. The editable property
     * @return bool|null
    */
    public function getEditable(): ?bool {
        return $this->editable;
    }

    /**
     * Gets the encrypted property value. The encrypted property
     * @return bool|null
    */
    public function getEncrypted(): ?bool {
        return $this->encrypted;
    }

    /**
     * Gets the entity property value. The entity property
     * @return CustomFieldDefinitionMultiSelect_entity|null
    */
    public function getEntity(): ?CustomFieldDefinitionMultiSelect_entity {
        return $this->entity;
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
            'config' => fn(ParseNode $n) => $o->setConfig($n->getObjectValue([CustomFieldDefinitionMultiSelect_config::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'editable' => fn(ParseNode $n) => $o->setEditable($n->getBooleanValue()),
            'encrypted' => fn(ParseNode $n) => $o->setEncrypted($n->getBooleanValue()),
            'entity' => fn(ParseNode $n) => $o->setEntity($n->getEnumValue(CustomFieldDefinitionMultiSelect_entity::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'layout' => fn(ParseNode $n) => $o->setLayout($n->getObjectValue([CustomFieldDefinitionMultiSelect_layout::class, 'createFromDiscriminatorValue'])),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getFloatValue()),
            'readAccess' => fn(ParseNode $n) => $o->setReadAccess($n->getObjectValue([CustomFieldAccess::class, 'createFromDiscriminatorValue'])),
            'required' => fn(ParseNode $n) => $o->setRequired($n->getBooleanValue()),
            'requiredWhen' => fn(ParseNode $n) => $o->setRequiredWhen($n->getObjectValue([CustomFieldDefinitionMultiSelect_requiredWhen::class, 'createFromDiscriminatorValue'])),
            'rules' => fn(ParseNode $n) => $o->setRules($n->getCollectionOfObjectValues([CustomFieldDefinitionMultiSelect_rules::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'visibleWhen' => fn(ParseNode $n) => $o->setVisibleWhen($n->getObjectValue([CustomFieldDefinitionMultiSelect_visibleWhen::class, 'createFromDiscriminatorValue'])),
            'writeAccess' => fn(ParseNode $n) => $o->setWriteAccess($n->getObjectValue([CustomFieldAccess::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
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
     * @return CustomFieldDefinitionMultiSelect_layout|null
    */
    public function getLayout(): ?CustomFieldDefinitionMultiSelect_layout {
        return $this->layout;
    }

    /**
     * Gets the position property value. The position property
     * @return float|null
    */
    public function getPosition(): ?float {
        return $this->position;
    }

    /**
     * Gets the readAccess property value. The readAccess property
     * @return CustomFieldAccess|null
    */
    public function getReadAccess(): ?CustomFieldAccess {
        return $this->readAccess;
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
     * @return CustomFieldDefinitionMultiSelect_requiredWhen|null
    */
    public function getRequiredWhen(): ?CustomFieldDefinitionMultiSelect_requiredWhen {
        return $this->requiredWhen;
    }

    /**
     * Gets the rules property value. The rules property
     * @return array<CustomFieldDefinitionMultiSelect_rules>|null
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
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the visibleWhen property value. The visibleWhen property
     * @return CustomFieldDefinitionMultiSelect_visibleWhen|null
    */
    public function getVisibleWhen(): ?CustomFieldDefinitionMultiSelect_visibleWhen {
        return $this->visibleWhen;
    }

    /**
     * Gets the writeAccess property value. The writeAccess property
     * @return CustomFieldAccess|null
    */
    public function getWriteAccess(): ?CustomFieldAccess {
        return $this->writeAccess;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('apiOnly', $this->getApiOnly());
        $writer->writeBooleanValue('apiOnlyReadOnly', $this->getApiOnlyReadOnly());
        $writer->writeObjectValue('config', $this->getConfig());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('editable', $this->getEditable());
        $writer->writeBooleanValue('encrypted', $this->getEncrypted());
        $writer->writeEnumValue('entity', $this->getEntity());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeObjectValue('layout', $this->getLayout());
        $writer->writeFloatValue('position', $this->getPosition());
        $writer->writeObjectValue('readAccess', $this->getReadAccess());
        $writer->writeBooleanValue('required', $this->getRequired());
        $writer->writeObjectValue('requiredWhen', $this->getRequiredWhen());
        $writer->writeCollectionOfObjectValues('rules', $this->getRules());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('visibleWhen', $this->getVisibleWhen());
        $writer->writeObjectValue('writeAccess', $this->getWriteAccess());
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
     * @param CustomFieldDefinitionMultiSelect_config|null $value Value to set for the config property.
    */
    public function setConfig(?CustomFieldDefinitionMultiSelect_config $value): void {
        $this->config = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the editable property value. The editable property
     * @param bool|null $value Value to set for the editable property.
    */
    public function setEditable(?bool $value): void {
        $this->editable = $value;
    }

    /**
     * Sets the encrypted property value. The encrypted property
     * @param bool|null $value Value to set for the encrypted property.
    */
    public function setEncrypted(?bool $value): void {
        $this->encrypted = $value;
    }

    /**
     * Sets the entity property value. The entity property
     * @param CustomFieldDefinitionMultiSelect_entity|null $value Value to set for the entity property.
    */
    public function setEntity(?CustomFieldDefinitionMultiSelect_entity $value): void {
        $this->entity = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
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
     * @param CustomFieldDefinitionMultiSelect_layout|null $value Value to set for the layout property.
    */
    public function setLayout(?CustomFieldDefinitionMultiSelect_layout $value): void {
        $this->layout = $value;
    }

    /**
     * Sets the position property value. The position property
     * @param float|null $value Value to set for the position property.
    */
    public function setPosition(?float $value): void {
        $this->position = $value;
    }

    /**
     * Sets the readAccess property value. The readAccess property
     * @param CustomFieldAccess|null $value Value to set for the readAccess property.
    */
    public function setReadAccess(?CustomFieldAccess $value): void {
        $this->readAccess = $value;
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
     * @param CustomFieldDefinitionMultiSelect_requiredWhen|null $value Value to set for the requiredWhen property.
    */
    public function setRequiredWhen(?CustomFieldDefinitionMultiSelect_requiredWhen $value): void {
        $this->requiredWhen = $value;
    }

    /**
     * Sets the rules property value. The rules property
     * @param array<CustomFieldDefinitionMultiSelect_rules>|null $value Value to set for the rules property.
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
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the visibleWhen property value. The visibleWhen property
     * @param CustomFieldDefinitionMultiSelect_visibleWhen|null $value Value to set for the visibleWhen property.
    */
    public function setVisibleWhen(?CustomFieldDefinitionMultiSelect_visibleWhen $value): void {
        $this->visibleWhen = $value;
    }

    /**
     * Sets the writeAccess property value. The writeAccess property
     * @param CustomFieldAccess|null $value Value to set for the writeAccess property.
    */
    public function setWriteAccess(?CustomFieldAccess $value): void {
        $this->writeAccess = $value;
    }

}
