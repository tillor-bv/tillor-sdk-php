<?php

namespace Tillor\Generated\Orgs\Item\Payments\Item\CreditRefundEpcQr;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreditRefundEpcQrGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $beneficiaryName The beneficiaryName property
    */
    private ?string $beneficiaryName = null;
    
    /**
     * @var string|null $creditDisplayId The creditDisplayId property
    */
    private ?string $creditDisplayId = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $iban The iban property
    */
    private ?string $iban = null;
    
    /**
     * @var string|null $qrCode The qrCode property
    */
    private ?string $qrCode = null;
    
    /**
     * @var string|null $structuredCommunication The structuredCommunication property
    */
    private ?string $structuredCommunication = null;
    
    /**
     * Instantiates a new CreditRefundEpcQrGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreditRefundEpcQrGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreditRefundEpcQrGetResponse {
        return new CreditRefundEpcQrGetResponse();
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
     * Gets the beneficiaryName property value. The beneficiaryName property
     * @return string|null
    */
    public function getBeneficiaryName(): ?string {
        return $this->beneficiaryName;
    }

    /**
     * Gets the creditDisplayId property value. The creditDisplayId property
     * @return string|null
    */
    public function getCreditDisplayId(): ?string {
        return $this->creditDisplayId;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'beneficiaryName' => fn(ParseNode $n) => $o->setBeneficiaryName($n->getStringValue()),
            'creditDisplayId' => fn(ParseNode $n) => $o->setCreditDisplayId($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'iban' => fn(ParseNode $n) => $o->setIban($n->getStringValue()),
            'qrCode' => fn(ParseNode $n) => $o->setQrCode($n->getStringValue()),
            'structuredCommunication' => fn(ParseNode $n) => $o->setStructuredCommunication($n->getStringValue()),
        ];
    }

    /**
     * Gets the iban property value. The iban property
     * @return string|null
    */
    public function getIban(): ?string {
        return $this->iban;
    }

    /**
     * Gets the qrCode property value. The qrCode property
     * @return string|null
    */
    public function getQrCode(): ?string {
        return $this->qrCode;
    }

    /**
     * Gets the structuredCommunication property value. The structuredCommunication property
     * @return string|null
    */
    public function getStructuredCommunication(): ?string {
        return $this->structuredCommunication;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('beneficiaryName', $this->getBeneficiaryName());
        $writer->writeStringValue('creditDisplayId', $this->getCreditDisplayId());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('iban', $this->getIban());
        $writer->writeStringValue('qrCode', $this->getQrCode());
        $writer->writeStringValue('structuredCommunication', $this->getStructuredCommunication());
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
     * Sets the beneficiaryName property value. The beneficiaryName property
     * @param string|null $value Value to set for the beneficiaryName property.
    */
    public function setBeneficiaryName(?string $value): void {
        $this->beneficiaryName = $value;
    }

    /**
     * Sets the creditDisplayId property value. The creditDisplayId property
     * @param string|null $value Value to set for the creditDisplayId property.
    */
    public function setCreditDisplayId(?string $value): void {
        $this->creditDisplayId = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the iban property value. The iban property
     * @param string|null $value Value to set for the iban property.
    */
    public function setIban(?string $value): void {
        $this->iban = $value;
    }

    /**
     * Sets the qrCode property value. The qrCode property
     * @param string|null $value Value to set for the qrCode property.
    */
    public function setQrCode(?string $value): void {
        $this->qrCode = $value;
    }

    /**
     * Sets the structuredCommunication property value. The structuredCommunication property
     * @param string|null $value Value to set for the structuredCommunication property.
    */
    public function setStructuredCommunication(?string $value): void {
        $this->structuredCommunication = $value;
    }

}
