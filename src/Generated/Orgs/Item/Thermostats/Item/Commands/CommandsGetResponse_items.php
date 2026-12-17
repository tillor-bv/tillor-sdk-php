<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item\Commands;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommandsGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $attempts The attempts property
    */
    private ?float $attempts = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var CommandsGetResponse_items_evidence|null $evidence The evidence property
    */
    private ?CommandsGetResponse_items_evidence $evidence = null;
    
    /**
     * @var DateTime|null $finishedAt The finishedAt property
    */
    private ?DateTime $finishedAt = null;
    
    /**
     * @var DateTime|null $firstSentAt The firstSentAt property
    */
    private ?DateTime $firstSentAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var CommandsGetResponse_items_kind|null $kind The kind property
    */
    private ?CommandsGetResponse_items_kind $kind = null;
    
    /**
     * @var string|null $lastError The lastError property
    */
    private ?string $lastError = null;
    
    /**
     * @var DateTime|null $lastSentAt The lastSentAt property
    */
    private ?DateTime $lastSentAt = null;
    
    /**
     * @var DateTime|null $nextAttemptAt The nextAttemptAt property
    */
    private ?DateTime $nextAttemptAt = null;
    
    /**
     * @var string|null $payload The payload property
    */
    private ?string $payload = null;
    
    /**
     * @var string|null $settingKey The settingKey property
    */
    private ?string $settingKey = null;
    
    /**
     * @var CommandsGetResponse_items_status|null $status The status property
    */
    private ?CommandsGetResponse_items_status $status = null;
    
    /**
     * @var CommandsGetResponse_items_thermostat|null $thermostat Only in the response when the request has `include=thermostat`.
    */
    private ?CommandsGetResponse_items_thermostat $thermostat = null;
    
    /**
     * @var string|null $thermostatId The thermostatId property
    */
    private ?string $thermostatId = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Instantiates a new CommandsGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommandsGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommandsGetResponse_items {
        return new CommandsGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attempts property value. The attempts property
     * @return float|null
    */
    public function getAttempts(): ?float {
        return $this->attempts;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdById property value. The createdById property
     * @return string|null
    */
    public function getCreatedById(): ?string {
        return $this->createdById;
    }

    /**
     * Gets the evidence property value. The evidence property
     * @return CommandsGetResponse_items_evidence|null
    */
    public function getEvidence(): ?CommandsGetResponse_items_evidence {
        return $this->evidence;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attempts' => fn(ParseNode $n) => $o->setAttempts($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'evidence' => fn(ParseNode $n) => $o->setEvidence($n->getEnumValue(CommandsGetResponse_items_evidence::class)),
            'finishedAt' => fn(ParseNode $n) => $o->setFinishedAt($n->getDateTimeValue()),
            'firstSentAt' => fn(ParseNode $n) => $o->setFirstSentAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(CommandsGetResponse_items_kind::class)),
            'lastError' => fn(ParseNode $n) => $o->setLastError($n->getStringValue()),
            'lastSentAt' => fn(ParseNode $n) => $o->setLastSentAt($n->getDateTimeValue()),
            'nextAttemptAt' => fn(ParseNode $n) => $o->setNextAttemptAt($n->getDateTimeValue()),
            'payload' => fn(ParseNode $n) => $o->setPayload($n->getStringValue()),
            'settingKey' => fn(ParseNode $n) => $o->setSettingKey($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CommandsGetResponse_items_status::class)),
            'thermostat' => fn(ParseNode $n) => $o->setThermostat($n->getObjectValue([CommandsGetResponse_items_thermostat::class, 'createFromDiscriminatorValue'])),
            'thermostatId' => fn(ParseNode $n) => $o->setThermostatId($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the finishedAt property value. The finishedAt property
     * @return DateTime|null
    */
    public function getFinishedAt(): ?DateTime {
        return $this->finishedAt;
    }

    /**
     * Gets the firstSentAt property value. The firstSentAt property
     * @return DateTime|null
    */
    public function getFirstSentAt(): ?DateTime {
        return $this->firstSentAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return CommandsGetResponse_items_kind|null
    */
    public function getKind(): ?CommandsGetResponse_items_kind {
        return $this->kind;
    }

    /**
     * Gets the lastError property value. The lastError property
     * @return string|null
    */
    public function getLastError(): ?string {
        return $this->lastError;
    }

    /**
     * Gets the lastSentAt property value. The lastSentAt property
     * @return DateTime|null
    */
    public function getLastSentAt(): ?DateTime {
        return $this->lastSentAt;
    }

    /**
     * Gets the nextAttemptAt property value. The nextAttemptAt property
     * @return DateTime|null
    */
    public function getNextAttemptAt(): ?DateTime {
        return $this->nextAttemptAt;
    }

    /**
     * Gets the payload property value. The payload property
     * @return string|null
    */
    public function getPayload(): ?string {
        return $this->payload;
    }

    /**
     * Gets the settingKey property value. The settingKey property
     * @return string|null
    */
    public function getSettingKey(): ?string {
        return $this->settingKey;
    }

    /**
     * Gets the status property value. The status property
     * @return CommandsGetResponse_items_status|null
    */
    public function getStatus(): ?CommandsGetResponse_items_status {
        return $this->status;
    }

    /**
     * Gets the thermostat property value. Only in the response when the request has `include=thermostat`.
     * @return CommandsGetResponse_items_thermostat|null
    */
    public function getThermostat(): ?CommandsGetResponse_items_thermostat {
        return $this->thermostat;
    }

    /**
     * Gets the thermostatId property value. The thermostatId property
     * @return string|null
    */
    public function getThermostatId(): ?string {
        return $this->thermostatId;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('attempts', $this->getAttempts());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeEnumValue('evidence', $this->getEvidence());
        $writer->writeDateTimeValue('finishedAt', $this->getFinishedAt());
        $writer->writeDateTimeValue('firstSentAt', $this->getFirstSentAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('lastError', $this->getLastError());
        $writer->writeDateTimeValue('lastSentAt', $this->getLastSentAt());
        $writer->writeDateTimeValue('nextAttemptAt', $this->getNextAttemptAt());
        $writer->writeStringValue('payload', $this->getPayload());
        $writer->writeStringValue('settingKey', $this->getSettingKey());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('thermostat', $this->getThermostat());
        $writer->writeStringValue('thermostatId', $this->getThermostatId());
        $writer->writeStringValue('type', $this->getType());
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
     * Sets the attempts property value. The attempts property
     * @param float|null $value Value to set for the attempts property.
    */
    public function setAttempts(?float $value): void {
        $this->attempts = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdById property value. The createdById property
     * @param string|null $value Value to set for the createdById property.
    */
    public function setCreatedById(?string $value): void {
        $this->createdById = $value;
    }

    /**
     * Sets the evidence property value. The evidence property
     * @param CommandsGetResponse_items_evidence|null $value Value to set for the evidence property.
    */
    public function setEvidence(?CommandsGetResponse_items_evidence $value): void {
        $this->evidence = $value;
    }

    /**
     * Sets the finishedAt property value. The finishedAt property
     * @param DateTime|null $value Value to set for the finishedAt property.
    */
    public function setFinishedAt(?DateTime $value): void {
        $this->finishedAt = $value;
    }

    /**
     * Sets the firstSentAt property value. The firstSentAt property
     * @param DateTime|null $value Value to set for the firstSentAt property.
    */
    public function setFirstSentAt(?DateTime $value): void {
        $this->firstSentAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param CommandsGetResponse_items_kind|null $value Value to set for the kind property.
    */
    public function setKind(?CommandsGetResponse_items_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the lastError property value. The lastError property
     * @param string|null $value Value to set for the lastError property.
    */
    public function setLastError(?string $value): void {
        $this->lastError = $value;
    }

    /**
     * Sets the lastSentAt property value. The lastSentAt property
     * @param DateTime|null $value Value to set for the lastSentAt property.
    */
    public function setLastSentAt(?DateTime $value): void {
        $this->lastSentAt = $value;
    }

    /**
     * Sets the nextAttemptAt property value. The nextAttemptAt property
     * @param DateTime|null $value Value to set for the nextAttemptAt property.
    */
    public function setNextAttemptAt(?DateTime $value): void {
        $this->nextAttemptAt = $value;
    }

    /**
     * Sets the payload property value. The payload property
     * @param string|null $value Value to set for the payload property.
    */
    public function setPayload(?string $value): void {
        $this->payload = $value;
    }

    /**
     * Sets the settingKey property value. The settingKey property
     * @param string|null $value Value to set for the settingKey property.
    */
    public function setSettingKey(?string $value): void {
        $this->settingKey = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CommandsGetResponse_items_status|null $value Value to set for the status property.
    */
    public function setStatus(?CommandsGetResponse_items_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the thermostat property value. Only in the response when the request has `include=thermostat`.
     * @param CommandsGetResponse_items_thermostat|null $value Value to set for the thermostat property.
    */
    public function setThermostat(?CommandsGetResponse_items_thermostat $value): void {
        $this->thermostat = $value;
    }

    /**
     * Sets the thermostatId property value. The thermostatId property
     * @param string|null $value Value to set for the thermostatId property.
    */
    public function setThermostatId(?string $value): void {
        $this->thermostatId = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
