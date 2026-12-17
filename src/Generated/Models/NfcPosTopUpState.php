<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NfcPosTopUpState implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var float|null $balance The balance property
    */
    private ?float $balance = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var NfcPosTopUpState_method|null $method The method property
    */
    private ?NfcPosTopUpState_method $method = null;
    
    /**
     * @var string|null $nfcTagId The nfcTagId property
    */
    private ?string $nfcTagId = null;
    
    /**
     * @var string|null $paymentId The paymentId property
    */
    private ?string $paymentId = null;
    
    /**
     * @var bool|null $settled The settled property
    */
    private ?bool $settled = null;
    
    /**
     * @var NfcPosTopUpState_status|null $status The status property
    */
    private ?NfcPosTopUpState_status $status = null;
    
    /**
     * @var string|null $topupId The topupId property
    */
    private ?string $topupId = null;
    
    /**
     * Instantiates a new NfcPosTopUpState and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NfcPosTopUpState
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NfcPosTopUpState {
        return new NfcPosTopUpState();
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
     * Gets the balance property value. The balance property
     * @return float|null
    */
    public function getBalance(): ?float {
        return $this->balance;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getFloatValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(NfcPosTopUpState_method::class)),
            'nfcTagId' => fn(ParseNode $n) => $o->setNfcTagId($n->getStringValue()),
            'paymentId' => fn(ParseNode $n) => $o->setPaymentId($n->getStringValue()),
            'settled' => fn(ParseNode $n) => $o->setSettled($n->getBooleanValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(NfcPosTopUpState_status::class)),
            'topupId' => fn(ParseNode $n) => $o->setTopupId($n->getStringValue()),
        ];
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the method property value. The method property
     * @return NfcPosTopUpState_method|null
    */
    public function getMethod(): ?NfcPosTopUpState_method {
        return $this->method;
    }

    /**
     * Gets the nfcTagId property value. The nfcTagId property
     * @return string|null
    */
    public function getNfcTagId(): ?string {
        return $this->nfcTagId;
    }

    /**
     * Gets the paymentId property value. The paymentId property
     * @return string|null
    */
    public function getPaymentId(): ?string {
        return $this->paymentId;
    }

    /**
     * Gets the settled property value. The settled property
     * @return bool|null
    */
    public function getSettled(): ?bool {
        return $this->settled;
    }

    /**
     * Gets the status property value. The status property
     * @return NfcPosTopUpState_status|null
    */
    public function getStatus(): ?NfcPosTopUpState_status {
        return $this->status;
    }

    /**
     * Gets the topupId property value. The topupId property
     * @return string|null
    */
    public function getTopupId(): ?string {
        return $this->topupId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeStringValue('nfcTagId', $this->getNfcTagId());
        $writer->writeStringValue('paymentId', $this->getPaymentId());
        $writer->writeBooleanValue('settled', $this->getSettled());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('topupId', $this->getTopupId());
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
     * Sets the balance property value. The balance property
     * @param float|null $value Value to set for the balance property.
    */
    public function setBalance(?float $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param NfcPosTopUpState_method|null $value Value to set for the method property.
    */
    public function setMethod(?NfcPosTopUpState_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the nfcTagId property value. The nfcTagId property
     * @param string|null $value Value to set for the nfcTagId property.
    */
    public function setNfcTagId(?string $value): void {
        $this->nfcTagId = $value;
    }

    /**
     * Sets the paymentId property value. The paymentId property
     * @param string|null $value Value to set for the paymentId property.
    */
    public function setPaymentId(?string $value): void {
        $this->paymentId = $value;
    }

    /**
     * Sets the settled property value. The settled property
     * @param bool|null $value Value to set for the settled property.
    */
    public function setSettled(?bool $value): void {
        $this->settled = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param NfcPosTopUpState_status|null $value Value to set for the status property.
    */
    public function setStatus(?NfcPosTopUpState_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the topupId property value. The topupId property
     * @param string|null $value Value to set for the topupId property.
    */
    public function setTopupId(?string $value): void {
        $this->topupId = $value;
    }

}
