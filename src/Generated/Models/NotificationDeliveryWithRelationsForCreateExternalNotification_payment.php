<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NotificationDeliveryWithRelationsForCreateExternalNotification_payment implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var NotificationDeliveryWithRelationsForCreateExternalNotification_payment_accountingSoftwareProvider|null $accountingSoftwareProvider The accountingSoftwareProvider property
    */
    private ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_accountingSoftwareProvider $accountingSoftwareProvider = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var float|null $amountRefunded The amountRefunded property
    */
    private ?float $amountRefunded = null;
    
    /**
     * @var float|null $amountRemaining The amountRemaining property
    */
    private ?float $amountRemaining = null;
    
    /**
     * @var NotificationDeliveryWithRelationsForCreateExternalNotification_payment_channel|null $channel The channel property
    */
    private ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_channel $channel = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var DateTime|null $delayUntil The delayUntil property
    */
    private ?DateTime $delayUntil = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var string|null $errorMessageTranslationKey The errorMessageTranslationKey property
    */
    private ?string $errorMessageTranslationKey = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var NotificationDeliveryWithRelationsForCreateExternalNotification_payment_method|null $method The method property
    */
    private ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_method $method = null;
    
    /**
     * @var DateTime|null $paidAt The paidAt property
    */
    private ?DateTime $paidAt = null;
    
    /**
     * @var string|null $paymentGroupId The paymentGroupId property
    */
    private ?string $paymentGroupId = null;
    
    /**
     * @var string|null $paymentReportId The paymentReportId property
    */
    private ?string $paymentReportId = null;
    
    /**
     * @var NotificationDeliveryWithRelationsForCreateExternalNotification_payment_provider|null $provider The provider property
    */
    private ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_provider $provider = null;
    
    /**
     * @var string|null $reference The reference property
    */
    private ?string $reference = null;
    
    /**
     * @var NotificationDeliveryWithRelationsForCreateExternalNotification_payment_status|null $status The status property
    */
    private ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new NotificationDeliveryWithRelationsForCreateExternalNotification_payment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NotificationDeliveryWithRelationsForCreateExternalNotification_payment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NotificationDeliveryWithRelationsForCreateExternalNotification_payment {
        return new NotificationDeliveryWithRelationsForCreateExternalNotification_payment();
    }

    /**
     * Gets the accountingSoftwareProvider property value. The accountingSoftwareProvider property
     * @return NotificationDeliveryWithRelationsForCreateExternalNotification_payment_accountingSoftwareProvider|null
    */
    public function getAccountingSoftwareProvider(): ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_accountingSoftwareProvider {
        return $this->accountingSoftwareProvider;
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
     * Gets the amountRefunded property value. The amountRefunded property
     * @return float|null
    */
    public function getAmountRefunded(): ?float {
        return $this->amountRefunded;
    }

    /**
     * Gets the amountRemaining property value. The amountRemaining property
     * @return float|null
    */
    public function getAmountRemaining(): ?float {
        return $this->amountRemaining;
    }

    /**
     * Gets the channel property value. The channel property
     * @return NotificationDeliveryWithRelationsForCreateExternalNotification_payment_channel|null
    */
    public function getChannel(): ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_channel {
        return $this->channel;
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
     * Gets the delayUntil property value. The delayUntil property
     * @return DateTime|null
    */
    public function getDelayUntil(): ?DateTime {
        return $this->delayUntil;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the errorMessage property value. The errorMessage property
     * @return string|null
    */
    public function getErrorMessage(): ?string {
        return $this->errorMessage;
    }

    /**
     * Gets the errorMessageTranslationKey property value. The errorMessageTranslationKey property
     * @return string|null
    */
    public function getErrorMessageTranslationKey(): ?string {
        return $this->errorMessageTranslationKey;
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
            'accountingSoftwareProvider' => fn(ParseNode $n) => $o->setAccountingSoftwareProvider($n->getEnumValue(NotificationDeliveryWithRelationsForCreateExternalNotification_payment_accountingSoftwareProvider::class)),
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'amountRefunded' => fn(ParseNode $n) => $o->setAmountRefunded($n->getFloatValue()),
            'amountRemaining' => fn(ParseNode $n) => $o->setAmountRemaining($n->getFloatValue()),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(NotificationDeliveryWithRelationsForCreateExternalNotification_payment_channel::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'delayUntil' => fn(ParseNode $n) => $o->setDelayUntil($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'errorMessageTranslationKey' => fn(ParseNode $n) => $o->setErrorMessageTranslationKey($n->getStringValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(NotificationDeliveryWithRelationsForCreateExternalNotification_payment_method::class)),
            'paidAt' => fn(ParseNode $n) => $o->setPaidAt($n->getDateTimeValue()),
            'paymentGroupId' => fn(ParseNode $n) => $o->setPaymentGroupId($n->getStringValue()),
            'paymentReportId' => fn(ParseNode $n) => $o->setPaymentReportId($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(NotificationDeliveryWithRelationsForCreateExternalNotification_payment_provider::class)),
            'reference' => fn(ParseNode $n) => $o->setReference($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(NotificationDeliveryWithRelationsForCreateExternalNotification_payment_status::class)),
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
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return string|null
    */
    public function getMandateId(): ?string {
        return $this->mandateId;
    }

    /**
     * Gets the method property value. The method property
     * @return NotificationDeliveryWithRelationsForCreateExternalNotification_payment_method|null
    */
    public function getMethod(): ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_method {
        return $this->method;
    }

    /**
     * Gets the paidAt property value. The paidAt property
     * @return DateTime|null
    */
    public function getPaidAt(): ?DateTime {
        return $this->paidAt;
    }

    /**
     * Gets the paymentGroupId property value. The paymentGroupId property
     * @return string|null
    */
    public function getPaymentGroupId(): ?string {
        return $this->paymentGroupId;
    }

    /**
     * Gets the paymentReportId property value. The paymentReportId property
     * @return string|null
    */
    public function getPaymentReportId(): ?string {
        return $this->paymentReportId;
    }

    /**
     * Gets the provider property value. The provider property
     * @return NotificationDeliveryWithRelationsForCreateExternalNotification_payment_provider|null
    */
    public function getProvider(): ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_provider {
        return $this->provider;
    }

    /**
     * Gets the reference property value. The reference property
     * @return string|null
    */
    public function getReference(): ?string {
        return $this->reference;
    }

    /**
     * Gets the status property value. The status property
     * @return NotificationDeliveryWithRelationsForCreateExternalNotification_payment_status|null
    */
    public function getStatus(): ?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_status {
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
        $writer->writeEnumValue('accountingSoftwareProvider', $this->getAccountingSoftwareProvider());
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeFloatValue('amountRefunded', $this->getAmountRefunded());
        $writer->writeFloatValue('amountRemaining', $this->getAmountRemaining());
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeDateTimeValue('delayUntil', $this->getDelayUntil());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('errorMessageTranslationKey', $this->getErrorMessageTranslationKey());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeDateTimeValue('paidAt', $this->getPaidAt());
        $writer->writeStringValue('paymentGroupId', $this->getPaymentGroupId());
        $writer->writeStringValue('paymentReportId', $this->getPaymentReportId());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeStringValue('reference', $this->getReference());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountingSoftwareProvider property value. The accountingSoftwareProvider property
     * @param NotificationDeliveryWithRelationsForCreateExternalNotification_payment_accountingSoftwareProvider|null $value Value to set for the accountingSoftwareProvider property.
    */
    public function setAccountingSoftwareProvider(?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_accountingSoftwareProvider $value): void {
        $this->accountingSoftwareProvider = $value;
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
     * Sets the amountRefunded property value. The amountRefunded property
     * @param float|null $value Value to set for the amountRefunded property.
    */
    public function setAmountRefunded(?float $value): void {
        $this->amountRefunded = $value;
    }

    /**
     * Sets the amountRemaining property value. The amountRemaining property
     * @param float|null $value Value to set for the amountRemaining property.
    */
    public function setAmountRemaining(?float $value): void {
        $this->amountRemaining = $value;
    }

    /**
     * Sets the channel property value. The channel property
     * @param NotificationDeliveryWithRelationsForCreateExternalNotification_payment_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_channel $value): void {
        $this->channel = $value;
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
     * Sets the delayUntil property value. The delayUntil property
     * @param DateTime|null $value Value to set for the delayUntil property.
    */
    public function setDelayUntil(?DateTime $value): void {
        $this->delayUntil = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the errorMessageTranslationKey property value. The errorMessageTranslationKey property
     * @param string|null $value Value to set for the errorMessageTranslationKey property.
    */
    public function setErrorMessageTranslationKey(?string $value): void {
        $this->errorMessageTranslationKey = $value;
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
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param string|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?string $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param NotificationDeliveryWithRelationsForCreateExternalNotification_payment_method|null $value Value to set for the method property.
    */
    public function setMethod(?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the paidAt property value. The paidAt property
     * @param DateTime|null $value Value to set for the paidAt property.
    */
    public function setPaidAt(?DateTime $value): void {
        $this->paidAt = $value;
    }

    /**
     * Sets the paymentGroupId property value. The paymentGroupId property
     * @param string|null $value Value to set for the paymentGroupId property.
    */
    public function setPaymentGroupId(?string $value): void {
        $this->paymentGroupId = $value;
    }

    /**
     * Sets the paymentReportId property value. The paymentReportId property
     * @param string|null $value Value to set for the paymentReportId property.
    */
    public function setPaymentReportId(?string $value): void {
        $this->paymentReportId = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param NotificationDeliveryWithRelationsForCreateExternalNotification_payment_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_provider $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the reference property value. The reference property
     * @param string|null $value Value to set for the reference property.
    */
    public function setReference(?string $value): void {
        $this->reference = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param NotificationDeliveryWithRelationsForCreateExternalNotification_payment_status|null $value Value to set for the status property.
    */
    public function setStatus(?NotificationDeliveryWithRelationsForCreateExternalNotification_payment_status $value): void {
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
     * Gets the accountingSoftwareMetadata property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getAccountingSoftwareMetadata(): mixed {
        return $this->additionalData['accountingSoftwareMetadata'] ?? null;
    }

    /**
     * Sets the accountingSoftwareMetadata property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the accountingSoftwareMetadata property.
    */
    public function setAccountingSoftwareMetadata(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['accountingSoftwareMetadata'] = $value;
    }

    /**
     * Gets the channelInfo property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getChannelInfo(): mixed {
        return $this->additionalData['channelInfo'] ?? null;
    }

    /**
     * Sets the channelInfo property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the channelInfo property.
    */
    public function setChannelInfo(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['channelInfo'] = $value;
    }

}
