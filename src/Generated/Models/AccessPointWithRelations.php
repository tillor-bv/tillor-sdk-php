<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessPointWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<AccessPointWithRelations_accessControllerLinks>|null $accessControllerLinks Only in the response when the request has `include=accessControllerLinks`.
    */
    private ?array $accessControllerLinks = null;
    
    /**
     * @var array<AccessLogEntry>|null $accessLogEntries Only in the response when the request has `include=accessLogEntries`.
    */
    private ?array $accessLogEntries = null;
    
    /**
     * @var AccessPointWithRelations_actuatorType|null $actuatorType The actuatorType property
    */
    private ?AccessPointWithRelations_actuatorType $actuatorType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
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
     * @var AccessPointWithRelations_physicalState|null $physicalState The physicalState property
    */
    private ?AccessPointWithRelations_physicalState $physicalState = null;
    
    /**
     * @var DateTime|null $physicalStateChangedAt The physicalStateChangedAt property
    */
    private ?DateTime $physicalStateChangedAt = null;
    
    /**
     * @var array<AccessPointWithRelations_stateEvents>|null $stateEvents Only in the response when the request has `include=stateEvents`.
    */
    private ?array $stateEvents = null;
    
    /**
     * @var AccessPointWithRelations_type|null $type The type property
    */
    private ?AccessPointWithRelations_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var array<VehiclePresence>|null $vehiclePresences Only in the response when the request has `include=vehiclePresences`.
    */
    private ?array $vehiclePresences = null;
    
    /**
     * Instantiates a new AccessPointWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessPointWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessPointWithRelations {
        return new AccessPointWithRelations();
    }

    /**
     * Gets the accessControllerLinks property value. Only in the response when the request has `include=accessControllerLinks`.
     * @return array<AccessPointWithRelations_accessControllerLinks>|null
    */
    public function getAccessControllerLinks(): ?array {
        return $this->accessControllerLinks;
    }

    /**
     * Gets the accessLogEntries property value. Only in the response when the request has `include=accessLogEntries`.
     * @return array<AccessLogEntry>|null
    */
    public function getAccessLogEntries(): ?array {
        return $this->accessLogEntries;
    }

    /**
     * Gets the actuatorType property value. The actuatorType property
     * @return AccessPointWithRelations_actuatorType|null
    */
    public function getActuatorType(): ?AccessPointWithRelations_actuatorType {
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
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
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
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessControllerLinks' => fn(ParseNode $n) => $o->setAccessControllerLinks($n->getCollectionOfObjectValues([AccessPointWithRelations_accessControllerLinks::class, 'createFromDiscriminatorValue'])),
            'accessLogEntries' => fn(ParseNode $n) => $o->setAccessLogEntries($n->getCollectionOfObjectValues([AccessLogEntry::class, 'createFromDiscriminatorValue'])),
            'actuatorType' => fn(ParseNode $n) => $o->setActuatorType($n->getEnumValue(AccessPointWithRelations_actuatorType::class)),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isActive' => fn(ParseNode $n) => $o->setIsActive($n->getBooleanValue()),
            'lastLprHeartbeatAt' => fn(ParseNode $n) => $o->setLastLprHeartbeatAt($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'physicalState' => fn(ParseNode $n) => $o->setPhysicalState($n->getEnumValue(AccessPointWithRelations_physicalState::class)),
            'physicalStateChangedAt' => fn(ParseNode $n) => $o->setPhysicalStateChangedAt($n->getDateTimeValue()),
            'stateEvents' => fn(ParseNode $n) => $o->setStateEvents($n->getCollectionOfObjectValues([AccessPointWithRelations_stateEvents::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(AccessPointWithRelations_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'vehiclePresences' => fn(ParseNode $n) => $o->setVehiclePresences($n->getCollectionOfObjectValues([VehiclePresence::class, 'createFromDiscriminatorValue'])),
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
     * @return AccessPointWithRelations_physicalState|null
    */
    public function getPhysicalState(): ?AccessPointWithRelations_physicalState {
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
     * Gets the stateEvents property value. Only in the response when the request has `include=stateEvents`.
     * @return array<AccessPointWithRelations_stateEvents>|null
    */
    public function getStateEvents(): ?array {
        return $this->stateEvents;
    }

    /**
     * Gets the type property value. The type property
     * @return AccessPointWithRelations_type|null
    */
    public function getType(): ?AccessPointWithRelations_type {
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
     * Gets the vehiclePresences property value. Only in the response when the request has `include=vehiclePresences`.
     * @return array<VehiclePresence>|null
    */
    public function getVehiclePresences(): ?array {
        return $this->vehiclePresences;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('accessControllerLinks', $this->getAccessControllerLinks());
        $writer->writeCollectionOfObjectValues('accessLogEntries', $this->getAccessLogEntries());
        $writer->writeEnumValue('actuatorType', $this->getActuatorType());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isActive', $this->getIsActive());
        $writer->writeDateTimeValue('lastLprHeartbeatAt', $this->getLastLprHeartbeatAt());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('physicalState', $this->getPhysicalState());
        $writer->writeDateTimeValue('physicalStateChangedAt', $this->getPhysicalStateChangedAt());
        $writer->writeCollectionOfObjectValues('stateEvents', $this->getStateEvents());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeCollectionOfObjectValues('vehiclePresences', $this->getVehiclePresences());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessControllerLinks property value. Only in the response when the request has `include=accessControllerLinks`.
     * @param array<AccessPointWithRelations_accessControllerLinks>|null $value Value to set for the accessControllerLinks property.
    */
    public function setAccessControllerLinks(?array $value): void {
        $this->accessControllerLinks = $value;
    }

    /**
     * Sets the accessLogEntries property value. Only in the response when the request has `include=accessLogEntries`.
     * @param array<AccessLogEntry>|null $value Value to set for the accessLogEntries property.
    */
    public function setAccessLogEntries(?array $value): void {
        $this->accessLogEntries = $value;
    }

    /**
     * Sets the actuatorType property value. The actuatorType property
     * @param AccessPointWithRelations_actuatorType|null $value Value to set for the actuatorType property.
    */
    public function setActuatorType(?AccessPointWithRelations_actuatorType $value): void {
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
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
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
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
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
     * @param AccessPointWithRelations_physicalState|null $value Value to set for the physicalState property.
    */
    public function setPhysicalState(?AccessPointWithRelations_physicalState $value): void {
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
     * Sets the stateEvents property value. Only in the response when the request has `include=stateEvents`.
     * @param array<AccessPointWithRelations_stateEvents>|null $value Value to set for the stateEvents property.
    */
    public function setStateEvents(?array $value): void {
        $this->stateEvents = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param AccessPointWithRelations_type|null $value Value to set for the type property.
    */
    public function setType(?AccessPointWithRelations_type $value): void {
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
     * Sets the vehiclePresences property value. Only in the response when the request has `include=vehiclePresences`.
     * @param array<VehiclePresence>|null $value Value to set for the vehiclePresences property.
    */
    public function setVehiclePresences(?array $value): void {
        $this->vehiclePresences = $value;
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
