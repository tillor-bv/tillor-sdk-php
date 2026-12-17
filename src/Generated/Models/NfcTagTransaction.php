<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NfcTagTransaction implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $actorId The actorId property
    */
    private ?string $actorId = null;
    
    /**
     * @var NfcTagTransaction_actorType|null $actorType The actorType property
    */
    private ?NfcTagTransaction_actorType $actorType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var NfcTagTransaction_cancelReason|null $cancelReason The cancelReason property
    */
    private ?NfcTagTransaction_cancelReason $cancelReason = null;
    
    /**
     * @var float|null $cardBalanceAfter The cardBalanceAfter property
    */
    private ?float $cardBalanceAfter = null;
    
    /**
     * @var float|null $cardBalanceBefore The cardBalanceBefore property
    */
    private ?float $cardBalanceBefore = null;
    
    /**
     * @var DateTime|null $confirmedAt The confirmedAt property
    */
    private ?DateTime $confirmedAt = null;
    
    /**
     * @var string|null $controllerId The controllerId property
    */
    private ?string $controllerId = null;
    
    /**
     * @var float|null $controllerSequence The controllerSequence property
    */
    private ?float $controllerSequence = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var NfcTagTransaction_medium|null $medium The medium property
    */
    private ?NfcTagTransaction_medium $medium = null;
    
    /**
     * @var string|null $nfcTagId The nfcTagId property
    */
    private ?string $nfcTagId = null;
    
    /**
     * @var DateTime|null $occurredAt The occurredAt property
    */
    private ?DateTime $occurredAt = null;
    
    /**
     * @var NfcTagTransaction_origin|null $origin The origin property
    */
    private ?NfcTagTransaction_origin $origin = null;
    
    /**
     * @var float|null $projectedBalance The projectedBalance property
    */
    private ?float $projectedBalance = null;
    
    /**
     * @var string|null $reasonTranslationKey The reasonTranslationKey property
    */
    private ?string $reasonTranslationKey = null;
    
    /**
     * @var NfcTagTransaction_status|null $status The status property
    */
    private ?NfcTagTransaction_status $status = null;
    
    /**
     * @var DateTime|null $syncedAt The syncedAt property
    */
    private ?DateTime $syncedAt = null;
    
    /**
     * @var string|null $tapId The tapId property
    */
    private ?string $tapId = null;
    
    /**
     * @var string|null $transactionId The transactionId property
    */
    private ?string $transactionId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new NfcTagTransaction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NfcTagTransaction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NfcTagTransaction {
        return new NfcTagTransaction();
    }

    /**
     * Gets the actorId property value. The actorId property
     * @return string|null
    */
    public function getActorId(): ?string {
        return $this->actorId;
    }

    /**
     * Gets the actorType property value. The actorType property
     * @return NfcTagTransaction_actorType|null
    */
    public function getActorType(): ?NfcTagTransaction_actorType {
        return $this->actorType;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the cancelReason property value. The cancelReason property
     * @return NfcTagTransaction_cancelReason|null
    */
    public function getCancelReason(): ?NfcTagTransaction_cancelReason {
        return $this->cancelReason;
    }

    /**
     * Gets the cardBalanceAfter property value. The cardBalanceAfter property
     * @return float|null
    */
    public function getCardBalanceAfter(): ?float {
        return $this->cardBalanceAfter;
    }

    /**
     * Gets the cardBalanceBefore property value. The cardBalanceBefore property
     * @return float|null
    */
    public function getCardBalanceBefore(): ?float {
        return $this->cardBalanceBefore;
    }

    /**
     * Gets the confirmedAt property value. The confirmedAt property
     * @return DateTime|null
    */
    public function getConfirmedAt(): ?DateTime {
        return $this->confirmedAt;
    }

    /**
     * Gets the controllerId property value. The controllerId property
     * @return string|null
    */
    public function getControllerId(): ?string {
        return $this->controllerId;
    }

    /**
     * Gets the controllerSequence property value. The controllerSequence property
     * @return float|null
    */
    public function getControllerSequence(): ?float {
        return $this->controllerSequence;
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
     * Gets the expiresAt property value. The expiresAt property
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actorId' => fn(ParseNode $n) => $o->setActorId($n->getStringValue()),
            'actorType' => fn(ParseNode $n) => $o->setActorType($n->getEnumValue(NfcTagTransaction_actorType::class)),
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'cancelReason' => fn(ParseNode $n) => $o->setCancelReason($n->getEnumValue(NfcTagTransaction_cancelReason::class)),
            'cardBalanceAfter' => fn(ParseNode $n) => $o->setCardBalanceAfter($n->getFloatValue()),
            'cardBalanceBefore' => fn(ParseNode $n) => $o->setCardBalanceBefore($n->getFloatValue()),
            'confirmedAt' => fn(ParseNode $n) => $o->setConfirmedAt($n->getDateTimeValue()),
            'controllerId' => fn(ParseNode $n) => $o->setControllerId($n->getStringValue()),
            'controllerSequence' => fn(ParseNode $n) => $o->setControllerSequence($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'medium' => fn(ParseNode $n) => $o->setMedium($n->getEnumValue(NfcTagTransaction_medium::class)),
            'nfcTagId' => fn(ParseNode $n) => $o->setNfcTagId($n->getStringValue()),
            'occurredAt' => fn(ParseNode $n) => $o->setOccurredAt($n->getDateTimeValue()),
            'origin' => fn(ParseNode $n) => $o->setOrigin($n->getEnumValue(NfcTagTransaction_origin::class)),
            'projectedBalance' => fn(ParseNode $n) => $o->setProjectedBalance($n->getFloatValue()),
            'reasonTranslationKey' => fn(ParseNode $n) => $o->setReasonTranslationKey($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(NfcTagTransaction_status::class)),
            'syncedAt' => fn(ParseNode $n) => $o->setSyncedAt($n->getDateTimeValue()),
            'tapId' => fn(ParseNode $n) => $o->setTapId($n->getStringValue()),
            'transactionId' => fn(ParseNode $n) => $o->setTransactionId($n->getStringValue()),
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
     * Gets the medium property value. The medium property
     * @return NfcTagTransaction_medium|null
    */
    public function getMedium(): ?NfcTagTransaction_medium {
        return $this->medium;
    }

    /**
     * Gets the nfcTagId property value. The nfcTagId property
     * @return string|null
    */
    public function getNfcTagId(): ?string {
        return $this->nfcTagId;
    }

    /**
     * Gets the occurredAt property value. The occurredAt property
     * @return DateTime|null
    */
    public function getOccurredAt(): ?DateTime {
        return $this->occurredAt;
    }

    /**
     * Gets the origin property value. The origin property
     * @return NfcTagTransaction_origin|null
    */
    public function getOrigin(): ?NfcTagTransaction_origin {
        return $this->origin;
    }

    /**
     * Gets the projectedBalance property value. The projectedBalance property
     * @return float|null
    */
    public function getProjectedBalance(): ?float {
        return $this->projectedBalance;
    }

    /**
     * Gets the reasonTranslationKey property value. The reasonTranslationKey property
     * @return string|null
    */
    public function getReasonTranslationKey(): ?string {
        return $this->reasonTranslationKey;
    }

    /**
     * Gets the status property value. The status property
     * @return NfcTagTransaction_status|null
    */
    public function getStatus(): ?NfcTagTransaction_status {
        return $this->status;
    }

    /**
     * Gets the syncedAt property value. The syncedAt property
     * @return DateTime|null
    */
    public function getSyncedAt(): ?DateTime {
        return $this->syncedAt;
    }

    /**
     * Gets the tapId property value. The tapId property
     * @return string|null
    */
    public function getTapId(): ?string {
        return $this->tapId;
    }

    /**
     * Gets the transactionId property value. The transactionId property
     * @return string|null
    */
    public function getTransactionId(): ?string {
        return $this->transactionId;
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
        $writer->writeStringValue('actorId', $this->getActorId());
        $writer->writeEnumValue('actorType', $this->getActorType());
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeEnumValue('cancelReason', $this->getCancelReason());
        $writer->writeFloatValue('cardBalanceAfter', $this->getCardBalanceAfter());
        $writer->writeFloatValue('cardBalanceBefore', $this->getCardBalanceBefore());
        $writer->writeDateTimeValue('confirmedAt', $this->getConfirmedAt());
        $writer->writeStringValue('controllerId', $this->getControllerId());
        $writer->writeFloatValue('controllerSequence', $this->getControllerSequence());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('medium', $this->getMedium());
        $writer->writeStringValue('nfcTagId', $this->getNfcTagId());
        $writer->writeDateTimeValue('occurredAt', $this->getOccurredAt());
        $writer->writeEnumValue('origin', $this->getOrigin());
        $writer->writeFloatValue('projectedBalance', $this->getProjectedBalance());
        $writer->writeStringValue('reasonTranslationKey', $this->getReasonTranslationKey());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('syncedAt', $this->getSyncedAt());
        $writer->writeStringValue('tapId', $this->getTapId());
        $writer->writeStringValue('transactionId', $this->getTransactionId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actorId property value. The actorId property
     * @param string|null $value Value to set for the actorId property.
    */
    public function setActorId(?string $value): void {
        $this->actorId = $value;
    }

    /**
     * Sets the actorType property value. The actorType property
     * @param NfcTagTransaction_actorType|null $value Value to set for the actorType property.
    */
    public function setActorType(?NfcTagTransaction_actorType $value): void {
        $this->actorType = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the cancelReason property value. The cancelReason property
     * @param NfcTagTransaction_cancelReason|null $value Value to set for the cancelReason property.
    */
    public function setCancelReason(?NfcTagTransaction_cancelReason $value): void {
        $this->cancelReason = $value;
    }

    /**
     * Sets the cardBalanceAfter property value. The cardBalanceAfter property
     * @param float|null $value Value to set for the cardBalanceAfter property.
    */
    public function setCardBalanceAfter(?float $value): void {
        $this->cardBalanceAfter = $value;
    }

    /**
     * Sets the cardBalanceBefore property value. The cardBalanceBefore property
     * @param float|null $value Value to set for the cardBalanceBefore property.
    */
    public function setCardBalanceBefore(?float $value): void {
        $this->cardBalanceBefore = $value;
    }

    /**
     * Sets the confirmedAt property value. The confirmedAt property
     * @param DateTime|null $value Value to set for the confirmedAt property.
    */
    public function setConfirmedAt(?DateTime $value): void {
        $this->confirmedAt = $value;
    }

    /**
     * Sets the controllerId property value. The controllerId property
     * @param string|null $value Value to set for the controllerId property.
    */
    public function setControllerId(?string $value): void {
        $this->controllerId = $value;
    }

    /**
     * Sets the controllerSequence property value. The controllerSequence property
     * @param float|null $value Value to set for the controllerSequence property.
    */
    public function setControllerSequence(?float $value): void {
        $this->controllerSequence = $value;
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
     * Sets the expiresAt property value. The expiresAt property
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the medium property value. The medium property
     * @param NfcTagTransaction_medium|null $value Value to set for the medium property.
    */
    public function setMedium(?NfcTagTransaction_medium $value): void {
        $this->medium = $value;
    }

    /**
     * Sets the nfcTagId property value. The nfcTagId property
     * @param string|null $value Value to set for the nfcTagId property.
    */
    public function setNfcTagId(?string $value): void {
        $this->nfcTagId = $value;
    }

    /**
     * Sets the occurredAt property value. The occurredAt property
     * @param DateTime|null $value Value to set for the occurredAt property.
    */
    public function setOccurredAt(?DateTime $value): void {
        $this->occurredAt = $value;
    }

    /**
     * Sets the origin property value. The origin property
     * @param NfcTagTransaction_origin|null $value Value to set for the origin property.
    */
    public function setOrigin(?NfcTagTransaction_origin $value): void {
        $this->origin = $value;
    }

    /**
     * Sets the projectedBalance property value. The projectedBalance property
     * @param float|null $value Value to set for the projectedBalance property.
    */
    public function setProjectedBalance(?float $value): void {
        $this->projectedBalance = $value;
    }

    /**
     * Sets the reasonTranslationKey property value. The reasonTranslationKey property
     * @param string|null $value Value to set for the reasonTranslationKey property.
    */
    public function setReasonTranslationKey(?string $value): void {
        $this->reasonTranslationKey = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param NfcTagTransaction_status|null $value Value to set for the status property.
    */
    public function setStatus(?NfcTagTransaction_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the syncedAt property value. The syncedAt property
     * @param DateTime|null $value Value to set for the syncedAt property.
    */
    public function setSyncedAt(?DateTime $value): void {
        $this->syncedAt = $value;
    }

    /**
     * Sets the tapId property value. The tapId property
     * @param string|null $value Value to set for the tapId property.
    */
    public function setTapId(?string $value): void {
        $this->tapId = $value;
    }

    /**
     * Sets the transactionId property value. The transactionId property
     * @param string|null $value Value to set for the transactionId property.
    */
    public function setTransactionId(?string $value): void {
        $this->transactionId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the reasonTranslationData property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getReasonTranslationData(): mixed {
        return $this->additionalData['reasonTranslationData'] ?? null;
    }

    /**
     * Sets the reasonTranslationData property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the reasonTranslationData property.
    */
    public function setReasonTranslationData(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['reasonTranslationData'] = $value;
    }

}
