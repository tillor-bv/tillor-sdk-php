<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessControllerWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<AccessControllerWithRelations_accessMethodTypes>|null $accessMethodTypes The accessMethodTypes property
    */
    private ?array $accessMethodTypes = null;
    
    /**
     * @var array<AccessControllerWithRelations_accessPointLinks>|null $accessPointLinks Only in the response when the request has `include=accessPointLinks`.
    */
    private ?array $accessPointLinks = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var string|null $controllerType The controllerType property
    */
    private ?string $controllerType = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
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
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<AccessMethodOperation>|null $operations Only in the response when the request has `include=operations`.
    */
    private ?array $operations = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new AccessControllerWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessControllerWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessControllerWithRelations {
        return new AccessControllerWithRelations();
    }

    /**
     * Gets the accessMethodTypes property value. The accessMethodTypes property
     * @return array<AccessControllerWithRelations_accessMethodTypes>|null
    */
    public function getAccessMethodTypes(): ?array {
        return $this->accessMethodTypes;
    }

    /**
     * Gets the accessPointLinks property value. Only in the response when the request has `include=accessPointLinks`.
     * @return array<AccessControllerWithRelations_accessPointLinks>|null
    */
    public function getAccessPointLinks(): ?array {
        return $this->accessPointLinks;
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
     * Gets the controllerType property value. The controllerType property
     * @return string|null
    */
    public function getControllerType(): ?string {
        return $this->controllerType;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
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
            'accessMethodTypes' => fn(ParseNode $n) => $o->setAccessMethodTypes($n->getCollectionOfEnumValues(AccessControllerWithRelations_accessMethodTypes::class)),
            'accessPointLinks' => fn(ParseNode $n) => $o->setAccessPointLinks($n->getCollectionOfObjectValues([AccessControllerWithRelations_accessPointLinks::class, 'createFromDiscriminatorValue'])),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'controllerType' => fn(ParseNode $n) => $o->setControllerType($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isActive' => fn(ParseNode $n) => $o->setIsActive($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'operations' => fn(ParseNode $n) => $o->setOperations($n->getCollectionOfObjectValues([AccessMethodOperation::class, 'createFromDiscriminatorValue'])),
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
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the operations property value. Only in the response when the request has `include=operations`.
     * @return array<AccessMethodOperation>|null
    */
    public function getOperations(): ?array {
        return $this->operations;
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
        $writer->writeCollectionOfEnumValues('accessMethodTypes', $this->getAccessMethodTypes());
        $writer->writeCollectionOfObjectValues('accessPointLinks', $this->getAccessPointLinks());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeStringValue('controllerType', $this->getControllerType());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isActive', $this->getIsActive());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('operations', $this->getOperations());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessMethodTypes property value. The accessMethodTypes property
     * @param array<AccessControllerWithRelations_accessMethodTypes>|null $value Value to set for the accessMethodTypes property.
    */
    public function setAccessMethodTypes(?array $value): void {
        $this->accessMethodTypes = $value;
    }

    /**
     * Sets the accessPointLinks property value. Only in the response when the request has `include=accessPointLinks`.
     * @param array<AccessControllerWithRelations_accessPointLinks>|null $value Value to set for the accessPointLinks property.
    */
    public function setAccessPointLinks(?array $value): void {
        $this->accessPointLinks = $value;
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
     * Sets the controllerType property value. The controllerType property
     * @param string|null $value Value to set for the controllerType property.
    */
    public function setControllerType(?string $value): void {
        $this->controllerType = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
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
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the operations property value. Only in the response when the request has `include=operations`.
     * @param array<AccessMethodOperation>|null $value Value to set for the operations property.
    */
    public function setOperations(?array $value): void {
        $this->operations = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the commandConfig property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCommandConfig(): mixed {
        return $this->additionalData['commandConfig'] ?? null;
    }

    /**
     * Sets the commandConfig property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the commandConfig property.
    */
    public function setCommandConfig(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['commandConfig'] = $value;
    }

}
