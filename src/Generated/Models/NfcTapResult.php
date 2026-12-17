<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NfcTapResult implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var float|null $authoritativeBalance The authoritativeBalance property
    */
    private ?float $authoritativeBalance = null;
    
    /**
     * @var bool|null $authorized The authorized property
    */
    private ?bool $authorized = null;
    
    /**
     * @var float|null $balance The balance property
    */
    private ?float $balance = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var float|null $projectedBalance The projectedBalance property
    */
    private ?float $projectedBalance = null;
    
    /**
     * @var NfcTapResult_rejectReason|null $rejectReason The rejectReason property
    */
    private ?NfcTapResult_rejectReason $rejectReason = null;
    
    /**
     * @var bool|null $requiresCardWrite The requiresCardWrite property
    */
    private ?bool $requiresCardWrite = null;
    
    /**
     * @var NfcTapResult_status|null $status The status property
    */
    private ?NfcTapResult_status $status = null;
    
    /**
     * @var string|null $tag The tag property
    */
    private ?string $tag = null;
    
    /**
     * @var string|null $tapId The tapId property
    */
    private ?string $tapId = null;
    
    /**
     * @var string|null $transactionId The transactionId property
    */
    private ?string $transactionId = null;
    
    /**
     * Instantiates a new NfcTapResult and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NfcTapResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NfcTapResult {
        return new NfcTapResult();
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
     * Gets the authoritativeBalance property value. The authoritativeBalance property
     * @return float|null
    */
    public function getAuthoritativeBalance(): ?float {
        return $this->authoritativeBalance;
    }

    /**
     * Gets the authorized property value. The authorized property
     * @return bool|null
    */
    public function getAuthorized(): ?bool {
        return $this->authorized;
    }

    /**
     * Gets the balance property value. The balance property
     * @return float|null
    */
    public function getBalance(): ?float {
        return $this->balance;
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
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'authoritativeBalance' => fn(ParseNode $n) => $o->setAuthoritativeBalance($n->getFloatValue()),
            'authorized' => fn(ParseNode $n) => $o->setAuthorized($n->getBooleanValue()),
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getFloatValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'projectedBalance' => fn(ParseNode $n) => $o->setProjectedBalance($n->getFloatValue()),
            'rejectReason' => fn(ParseNode $n) => $o->setRejectReason($n->getEnumValue(NfcTapResult_rejectReason::class)),
            'requiresCardWrite' => fn(ParseNode $n) => $o->setRequiresCardWrite($n->getBooleanValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(NfcTapResult_status::class)),
            'tag' => fn(ParseNode $n) => $o->setTag($n->getStringValue()),
            'tapId' => fn(ParseNode $n) => $o->setTapId($n->getStringValue()),
            'transactionId' => fn(ParseNode $n) => $o->setTransactionId($n->getStringValue()),
        ];
    }

    /**
     * Gets the projectedBalance property value. The projectedBalance property
     * @return float|null
    */
    public function getProjectedBalance(): ?float {
        return $this->projectedBalance;
    }

    /**
     * Gets the rejectReason property value. The rejectReason property
     * @return NfcTapResult_rejectReason|null
    */
    public function getRejectReason(): ?NfcTapResult_rejectReason {
        return $this->rejectReason;
    }

    /**
     * Gets the requiresCardWrite property value. The requiresCardWrite property
     * @return bool|null
    */
    public function getRequiresCardWrite(): ?bool {
        return $this->requiresCardWrite;
    }

    /**
     * Gets the status property value. The status property
     * @return NfcTapResult_status|null
    */
    public function getStatus(): ?NfcTapResult_status {
        return $this->status;
    }

    /**
     * Gets the tag property value. The tag property
     * @return string|null
    */
    public function getTag(): ?string {
        return $this->tag;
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeFloatValue('authoritativeBalance', $this->getAuthoritativeBalance());
        $writer->writeBooleanValue('authorized', $this->getAuthorized());
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeFloatValue('projectedBalance', $this->getProjectedBalance());
        $writer->writeEnumValue('rejectReason', $this->getRejectReason());
        $writer->writeBooleanValue('requiresCardWrite', $this->getRequiresCardWrite());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('tag', $this->getTag());
        $writer->writeStringValue('tapId', $this->getTapId());
        $writer->writeStringValue('transactionId', $this->getTransactionId());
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
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the authoritativeBalance property value. The authoritativeBalance property
     * @param float|null $value Value to set for the authoritativeBalance property.
    */
    public function setAuthoritativeBalance(?float $value): void {
        $this->authoritativeBalance = $value;
    }

    /**
     * Sets the authorized property value. The authorized property
     * @param bool|null $value Value to set for the authorized property.
    */
    public function setAuthorized(?bool $value): void {
        $this->authorized = $value;
    }

    /**
     * Sets the balance property value. The balance property
     * @param float|null $value Value to set for the balance property.
    */
    public function setBalance(?float $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the expiresAt property value. The expiresAt property
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the projectedBalance property value. The projectedBalance property
     * @param float|null $value Value to set for the projectedBalance property.
    */
    public function setProjectedBalance(?float $value): void {
        $this->projectedBalance = $value;
    }

    /**
     * Sets the rejectReason property value. The rejectReason property
     * @param NfcTapResult_rejectReason|null $value Value to set for the rejectReason property.
    */
    public function setRejectReason(?NfcTapResult_rejectReason $value): void {
        $this->rejectReason = $value;
    }

    /**
     * Sets the requiresCardWrite property value. The requiresCardWrite property
     * @param bool|null $value Value to set for the requiresCardWrite property.
    */
    public function setRequiresCardWrite(?bool $value): void {
        $this->requiresCardWrite = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param NfcTapResult_status|null $value Value to set for the status property.
    */
    public function setStatus(?NfcTapResult_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tag property value. The tag property
     * @param string|null $value Value to set for the tag property.
    */
    public function setTag(?string $value): void {
        $this->tag = $value;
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

}
