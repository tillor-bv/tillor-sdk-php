<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=mandate`.
*/
class MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastUsedAt The lastUsedAt property
    */
    private ?DateTime $lastUsedAt = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var float|null $maximumAmount The maximumAmount property
    */
    private ?float $maximumAmount = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_paymentMethod|null $paymentMethod The paymentMethod property
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_paymentMethod $paymentMethod = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_provider|null $provider The provider property
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_provider $provider = null;
    
    /**
     * @var string|null $setupPaymentId The setupPaymentId property
    */
    private ?string $setupPaymentId = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_status|null $status The status property
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate {
        return new MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate();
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
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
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
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastUsedAt' => fn(ParseNode $n) => $o->setLastUsedAt($n->getDateTimeValue()),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'maximumAmount' => fn(ParseNode $n) => $o->setMaximumAmount($n->getFloatValue()),
            'paymentMethod' => fn(ParseNode $n) => $o->setPaymentMethod($n->getEnumValue(MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_paymentMethod::class)),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_provider::class)),
            'setupPaymentId' => fn(ParseNode $n) => $o->setSetupPaymentId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_status::class)),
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
     * Gets the lastUsedAt property value. The lastUsedAt property
     * @return DateTime|null
    */
    public function getLastUsedAt(): ?DateTime {
        return $this->lastUsedAt;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return string|null
    */
    public function getMandateId(): ?string {
        return $this->mandateId;
    }

    /**
     * Gets the maximumAmount property value. The maximumAmount property
     * @return float|null
    */
    public function getMaximumAmount(): ?float {
        return $this->maximumAmount;
    }

    /**
     * Gets the paymentMethod property value. The paymentMethod property
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_paymentMethod|null
    */
    public function getPaymentMethod(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_paymentMethod {
        return $this->paymentMethod;
    }

    /**
     * Gets the provider property value. The provider property
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_provider|null
    */
    public function getProvider(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_provider {
        return $this->provider;
    }

    /**
     * Gets the setupPaymentId property value. The setupPaymentId property
     * @return string|null
    */
    public function getSetupPaymentId(): ?string {
        return $this->setupPaymentId;
    }

    /**
     * Gets the status property value. The status property
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_status|null
    */
    public function getStatus(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_status {
        return $this->status;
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
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastUsedAt', $this->getLastUsedAt());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeFloatValue('maximumAmount', $this->getMaximumAmount());
        $writer->writeEnumValue('paymentMethod', $this->getPaymentMethod());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeStringValue('setupPaymentId', $this->getSetupPaymentId());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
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
     * Sets the lastUsedAt property value. The lastUsedAt property
     * @param DateTime|null $value Value to set for the lastUsedAt property.
    */
    public function setLastUsedAt(?DateTime $value): void {
        $this->lastUsedAt = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param string|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?string $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the maximumAmount property value. The maximumAmount property
     * @param float|null $value Value to set for the maximumAmount property.
    */
    public function setMaximumAmount(?float $value): void {
        $this->maximumAmount = $value;
    }

    /**
     * Sets the paymentMethod property value. The paymentMethod property
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_paymentMethod|null $value Value to set for the paymentMethod property.
    */
    public function setPaymentMethod(?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_paymentMethod $value): void {
        $this->paymentMethod = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_provider $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the setupPaymentId property value. The setupPaymentId property
     * @param string|null $value Value to set for the setupPaymentId property.
    */
    public function setSetupPaymentId(?string $value): void {
        $this->setupPaymentId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_status|null $value Value to set for the status property.
    */
    public function setStatus(?MandateAgreementWithCustomerAndMandateAndSignedDocument_mandate_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the providerInfo property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getProviderInfo(): mixed {
        return $this->additionalData['providerInfo'] ?? null;
    }

    /**
     * Sets the providerInfo property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the providerInfo property.
    */
    public function setProviderInfo(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['providerInfo'] = $value;
    }

}
