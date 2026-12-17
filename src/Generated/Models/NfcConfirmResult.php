<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NfcConfirmResult implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $authoritativeBalance The authoritativeBalance property
    */
    private ?float $authoritativeBalance = null;
    
    /**
     * @var float|null $balance The balance property
    */
    private ?float $balance = null;
    
    /**
     * @var bool|null $committed The committed property
    */
    private ?bool $committed = null;
    
    /**
     * @var bool|null $expired The expired property
    */
    private ?bool $expired = null;
    
    /**
     * @var NfcConfirmResult_status|null $status The status property
    */
    private ?NfcConfirmResult_status $status = null;
    
    /**
     * @var string|null $tapId The tapId property
    */
    private ?string $tapId = null;
    
    /**
     * @var string|null $transactionId The transactionId property
    */
    private ?string $transactionId = null;
    
    /**
     * Instantiates a new NfcConfirmResult and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NfcConfirmResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NfcConfirmResult {
        return new NfcConfirmResult();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authoritativeBalance property value. The authoritativeBalance property
     * @return float|null
    */
    public function getAuthoritativeBalance(): ?float {
        return $this->authoritativeBalance;
    }

    /**
     * Gets the balance property value. The balance property
     * @return float|null
    */
    public function getBalance(): ?float {
        return $this->balance;
    }

    /**
     * Gets the committed property value. The committed property
     * @return bool|null
    */
    public function getCommitted(): ?bool {
        return $this->committed;
    }

    /**
     * Gets the expired property value. The expired property
     * @return bool|null
    */
    public function getExpired(): ?bool {
        return $this->expired;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authoritativeBalance' => fn(ParseNode $n) => $o->setAuthoritativeBalance($n->getFloatValue()),
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getFloatValue()),
            'committed' => fn(ParseNode $n) => $o->setCommitted($n->getBooleanValue()),
            'expired' => fn(ParseNode $n) => $o->setExpired($n->getBooleanValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(NfcConfirmResult_status::class)),
            'tapId' => fn(ParseNode $n) => $o->setTapId($n->getStringValue()),
            'transactionId' => fn(ParseNode $n) => $o->setTransactionId($n->getStringValue()),
        ];
    }

    /**
     * Gets the status property value. The status property
     * @return NfcConfirmResult_status|null
    */
    public function getStatus(): ?NfcConfirmResult_status {
        return $this->status;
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
        $writer->writeFloatValue('authoritativeBalance', $this->getAuthoritativeBalance());
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeBooleanValue('committed', $this->getCommitted());
        $writer->writeBooleanValue('expired', $this->getExpired());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the authoritativeBalance property value. The authoritativeBalance property
     * @param float|null $value Value to set for the authoritativeBalance property.
    */
    public function setAuthoritativeBalance(?float $value): void {
        $this->authoritativeBalance = $value;
    }

    /**
     * Sets the balance property value. The balance property
     * @param float|null $value Value to set for the balance property.
    */
    public function setBalance(?float $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the committed property value. The committed property
     * @param bool|null $value Value to set for the committed property.
    */
    public function setCommitted(?bool $value): void {
        $this->committed = $value;
    }

    /**
     * Sets the expired property value. The expired property
     * @param bool|null $value Value to set for the expired property.
    */
    public function setExpired(?bool $value): void {
        $this->expired = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param NfcConfirmResult_status|null $value Value to set for the status property.
    */
    public function setStatus(?NfcConfirmResult_status $value): void {
        $this->status = $value;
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
