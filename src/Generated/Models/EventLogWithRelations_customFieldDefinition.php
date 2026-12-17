<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=customFieldDefinition`.
*/
class EventLogWithRelations_customFieldDefinition implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $encrypted The encrypted property
    */
    private ?bool $encrypted = null;
    
    /**
     * @var EventLogWithRelations_customFieldDefinition_entity|null $entity The entity property
    */
    private ?EventLogWithRelations_customFieldDefinition_entity $entity = null;
    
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
     * @var float|null $position The position property
    */
    private ?float $position = null;
    
    /**
     * @var bool|null $required The required property
    */
    private ?bool $required = null;
    
    /**
     * @var EventLogWithRelations_customFieldDefinition_type|null $type The type property
    */
    private ?EventLogWithRelations_customFieldDefinition_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new EventLogWithRelations_customFieldDefinition and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EventLogWithRelations_customFieldDefinition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EventLogWithRelations_customFieldDefinition {
        return new EventLogWithRelations_customFieldDefinition();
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
     * Gets the encrypted property value. The encrypted property
     * @return bool|null
    */
    public function getEncrypted(): ?bool {
        return $this->encrypted;
    }

    /**
     * Gets the entity property value. The entity property
     * @return EventLogWithRelations_customFieldDefinition_entity|null
    */
    public function getEntity(): ?EventLogWithRelations_customFieldDefinition_entity {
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
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'encrypted' => fn(ParseNode $n) => $o->setEncrypted($n->getBooleanValue()),
            'entity' => fn(ParseNode $n) => $o->setEntity($n->getEnumValue(EventLogWithRelations_customFieldDefinition_entity::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getFloatValue()),
            'required' => fn(ParseNode $n) => $o->setRequired($n->getBooleanValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(EventLogWithRelations_customFieldDefinition_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the position property value. The position property
     * @return float|null
    */
    public function getPosition(): ?float {
        return $this->position;
    }

    /**
     * Gets the required property value. The required property
     * @return bool|null
    */
    public function getRequired(): ?bool {
        return $this->required;
    }

    /**
     * Gets the type property value. The type property
     * @return EventLogWithRelations_customFieldDefinition_type|null
    */
    public function getType(): ?EventLogWithRelations_customFieldDefinition_type {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('apiOnly', $this->getApiOnly());
        $writer->writeBooleanValue('apiOnlyReadOnly', $this->getApiOnlyReadOnly());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('encrypted', $this->getEncrypted());
        $writer->writeEnumValue('entity', $this->getEntity());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('position', $this->getPosition());
        $writer->writeBooleanValue('required', $this->getRequired());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the encrypted property value. The encrypted property
     * @param bool|null $value Value to set for the encrypted property.
    */
    public function setEncrypted(?bool $value): void {
        $this->encrypted = $value;
    }

    /**
     * Sets the entity property value. The entity property
     * @param EventLogWithRelations_customFieldDefinition_entity|null $value Value to set for the entity property.
    */
    public function setEntity(?EventLogWithRelations_customFieldDefinition_entity $value): void {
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
     * Sets the position property value. The position property
     * @param float|null $value Value to set for the position property.
    */
    public function setPosition(?float $value): void {
        $this->position = $value;
    }

    /**
     * Sets the required property value. The required property
     * @param bool|null $value Value to set for the required property.
    */
    public function setRequired(?bool $value): void {
        $this->required = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param EventLogWithRelations_customFieldDefinition_type|null $value Value to set for the type property.
    */
    public function setType(?EventLogWithRelations_customFieldDefinition_type $value): void {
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
     * Gets the config property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getConfig(): mixed {
        return $this->additionalData['config'] ?? null;
    }

    /**
     * Sets the config property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the config property.
    */
    public function setConfig(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['config'] = $value;
    }

    /**
     * Gets the layout property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getLayout(): mixed {
        return $this->additionalData['layout'] ?? null;
    }

    /**
     * Sets the layout property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the layout property.
    */
    public function setLayout(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['layout'] = $value;
    }

    /**
     * Gets the readAccess property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getReadAccess(): mixed {
        return $this->additionalData['readAccess'] ?? null;
    }

    /**
     * Sets the readAccess property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the readAccess property.
    */
    public function setReadAccess(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['readAccess'] = $value;
    }

    /**
     * Gets the requiredWhen property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getRequiredWhen(): mixed {
        return $this->additionalData['requiredWhen'] ?? null;
    }

    /**
     * Sets the requiredWhen property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the requiredWhen property.
    */
    public function setRequiredWhen(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['requiredWhen'] = $value;
    }

    /**
     * Gets the rules property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getRules(): mixed {
        return $this->additionalData['rules'] ?? null;
    }

    /**
     * Sets the rules property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the rules property.
    */
    public function setRules(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['rules'] = $value;
    }

    /**
     * Gets the visibleWhen property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getVisibleWhen(): mixed {
        return $this->additionalData['visibleWhen'] ?? null;
    }

    /**
     * Sets the visibleWhen property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the visibleWhen property.
    */
    public function setVisibleWhen(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['visibleWhen'] = $value;
    }

    /**
     * Gets the writeAccess property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getWriteAccess(): mixed {
        return $this->additionalData['writeAccess'] ?? null;
    }

    /**
     * Sets the writeAccess property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the writeAccess property.
    */
    public function setWriteAccess(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['writeAccess'] = $value;
    }

}
