<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=accessPoint`.
*/
class AccessLogEntryWithRelations_accessPoint implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var AccessLogEntryWithRelations_accessPoint_actuatorType|null $actuatorType The actuatorType property
    */
    private ?AccessLogEntryWithRelations_accessPoint_actuatorType $actuatorType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isActive The isActive property
    */
    private ?bool $isActive = null;
    
    /**
     * @var DateTime|null $lastLprHeartbeatAt The lastLprHeartbeatAt property
    */
    private ?DateTime $lastLprHeartbeatAt = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var AccessLogEntryWithRelations_accessPoint_physicalState|null $physicalState The physicalState property
    */
    private ?AccessLogEntryWithRelations_accessPoint_physicalState $physicalState = null;
    
    /**
     * @var DateTime|null $physicalStateChangedAt The physicalStateChangedAt property
    */
    private ?DateTime $physicalStateChangedAt = null;
    
    /**
     * @var AccessLogEntryWithRelations_accessPoint_type|null $type The type property
    */
    private ?AccessLogEntryWithRelations_accessPoint_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new AccessLogEntryWithRelations_accessPoint and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessLogEntryWithRelations_accessPoint
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessLogEntryWithRelations_accessPoint {
        return new AccessLogEntryWithRelations_accessPoint();
    }

    /**
     * Gets the actuatorType property value. The actuatorType property
     * @return AccessLogEntryWithRelations_accessPoint_actuatorType|null
    */
    public function getActuatorType(): ?AccessLogEntryWithRelations_accessPoint_actuatorType {
        return $this->actuatorType;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actuatorType' => fn(ParseNode $n) => $o->setActuatorType($n->getEnumValue(AccessLogEntryWithRelations_accessPoint_actuatorType::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isActive' => fn(ParseNode $n) => $o->setIsActive($n->getBooleanValue()),
            'lastLprHeartbeatAt' => fn(ParseNode $n) => $o->setLastLprHeartbeatAt($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'physicalState' => fn(ParseNode $n) => $o->setPhysicalState($n->getEnumValue(AccessLogEntryWithRelations_accessPoint_physicalState::class)),
            'physicalStateChangedAt' => fn(ParseNode $n) => $o->setPhysicalStateChangedAt($n->getDateTimeValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(AccessLogEntryWithRelations_accessPoint_type::class)),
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
     * Gets the isActive property value. The isActive property
     * @return bool|null
    */
    public function getIsActive(): ?bool {
        return $this->isActive;
    }

    /**
     * Gets the lastLprHeartbeatAt property value. The lastLprHeartbeatAt property
     * @return DateTime|null
    */
    public function getLastLprHeartbeatAt(): ?DateTime {
        return $this->lastLprHeartbeatAt;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the physicalState property value. The physicalState property
     * @return AccessLogEntryWithRelations_accessPoint_physicalState|null
    */
    public function getPhysicalState(): ?AccessLogEntryWithRelations_accessPoint_physicalState {
        return $this->physicalState;
    }

    /**
     * Gets the physicalStateChangedAt property value. The physicalStateChangedAt property
     * @return DateTime|null
    */
    public function getPhysicalStateChangedAt(): ?DateTime {
        return $this->physicalStateChangedAt;
    }

    /**
     * Gets the type property value. The type property
     * @return AccessLogEntryWithRelations_accessPoint_type|null
    */
    public function getType(): ?AccessLogEntryWithRelations_accessPoint_type {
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
        $writer->writeEnumValue('actuatorType', $this->getActuatorType());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isActive', $this->getIsActive());
        $writer->writeDateTimeValue('lastLprHeartbeatAt', $this->getLastLprHeartbeatAt());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('physicalState', $this->getPhysicalState());
        $writer->writeDateTimeValue('physicalStateChangedAt', $this->getPhysicalStateChangedAt());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actuatorType property value. The actuatorType property
     * @param AccessLogEntryWithRelations_accessPoint_actuatorType|null $value Value to set for the actuatorType property.
    */
    public function setActuatorType(?AccessLogEntryWithRelations_accessPoint_actuatorType $value): void {
        $this->actuatorType = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isActive property value. The isActive property
     * @param bool|null $value Value to set for the isActive property.
    */
    public function setIsActive(?bool $value): void {
        $this->isActive = $value;
    }

    /**
     * Sets the lastLprHeartbeatAt property value. The lastLprHeartbeatAt property
     * @param DateTime|null $value Value to set for the lastLprHeartbeatAt property.
    */
    public function setLastLprHeartbeatAt(?DateTime $value): void {
        $this->lastLprHeartbeatAt = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the physicalState property value. The physicalState property
     * @param AccessLogEntryWithRelations_accessPoint_physicalState|null $value Value to set for the physicalState property.
    */
    public function setPhysicalState(?AccessLogEntryWithRelations_accessPoint_physicalState $value): void {
        $this->physicalState = $value;
    }

    /**
     * Sets the physicalStateChangedAt property value. The physicalStateChangedAt property
     * @param DateTime|null $value Value to set for the physicalStateChangedAt property.
    */
    public function setPhysicalStateChangedAt(?DateTime $value): void {
        $this->physicalStateChangedAt = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param AccessLogEntryWithRelations_accessPoint_type|null $value Value to set for the type property.
    */
    public function setType(?AccessLogEntryWithRelations_accessPoint_type $value): void {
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
     * Gets the closeConfig property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCloseConfig(): mixed {
        return $this->additionalData['closeConfig'] ?? null;
    }

    /**
     * Sets the closeConfig property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the closeConfig property.
    */
    public function setCloseConfig(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['closeConfig'] = $value;
    }

    /**
     * Gets the dialPinCodes property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getDialPinCodes(): mixed {
        return $this->additionalData['dialPinCodes'] ?? null;
    }

    /**
     * Sets the dialPinCodes property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the dialPinCodes property.
    */
    public function setDialPinCodes(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['dialPinCodes'] = $value;
    }

    /**
     * Gets the openConfig property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getOpenConfig(): mixed {
        return $this->additionalData['openConfig'] ?? null;
    }

    /**
     * Sets the openConfig property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the openConfig property.
    */
    public function setOpenConfig(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['openConfig'] = $value;
    }

}
