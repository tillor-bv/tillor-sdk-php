<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PaymentWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var PaymentWithRelations_accountingSoftwareProvider|null $accountingSoftwareProvider The accountingSoftwareProvider property
    */
    private ?PaymentWithRelations_accountingSoftwareProvider $accountingSoftwareProvider = null;
    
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
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var PaymentWithRelations_bankAccountTransaction|null $bankAccountTransaction Only in the response when the request has `include=bankAccountTransaction`.
    */
    private ?PaymentWithRelations_bankAccountTransaction $bankAccountTransaction = null;
    
    /**
     * @var PaymentWithRelations_channel|null $channel The channel property
    */
    private ?PaymentWithRelations_channel $channel = null;
    
    /**
     * @var array<Comment>|null $comments Only in the response when the request has `include=comments`.
    */
    private ?array $comments = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var PaymentWithRelations_createdBy|null $createdBy Only in the response when the request has `include=createdBy`.
    */
    private ?PaymentWithRelations_createdBy $createdBy = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var PaymentWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?PaymentWithRelations_customer $customer = null;
    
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
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var PaymentWithRelations_invoice|null $invoice Only in the response when the request has `include=invoice`.
    */
    private ?PaymentWithRelations_invoice $invoice = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var PaymentWithRelations_mandate|null $mandate Only in the response when the request has `include=mandate`.
    */
    private ?PaymentWithRelations_mandate $mandate = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var PaymentWithRelations_method|null $method The method property
    */
    private ?PaymentWithRelations_method $method = null;
    
    /**
     * @var array<NotificationDelivery>|null $notificationDeliveries Only in the response when the request has `include=notificationDeliveries`.
    */
    private ?array $notificationDeliveries = null;
    
    /**
     * @var DateTime|null $paidAt The paidAt property
    */
    private ?DateTime $paidAt = null;
    
    /**
     * @var PaymentWithRelations_paymentGroup|null $paymentGroup Only in the response when the request has `include=paymentGroup`.
    */
    private ?PaymentWithRelations_paymentGroup $paymentGroup = null;
    
    /**
     * @var string|null $paymentGroupId The paymentGroupId property
    */
    private ?string $paymentGroupId = null;
    
    /**
     * @var PaymentWithRelations_paymentReport|null $paymentReport Only in the response when the request has `include=paymentReport`.
    */
    private ?PaymentWithRelations_paymentReport $paymentReport = null;
    
    /**
     * @var string|null $paymentReportId The paymentReportId property
    */
    private ?string $paymentReportId = null;
    
    /**
     * @var PaymentWithRelations_provider|null $provider The provider property
    */
    private ?PaymentWithRelations_provider $provider = null;
    
    /**
     * @var string|null $reference The reference property
    */
    private ?string $reference = null;
    
    /**
     * @var PaymentWithRelations_setupMandate|null $setupMandate Only in the response when the request has `include=setupMandate`.
    */
    private ?PaymentWithRelations_setupMandate $setupMandate = null;
    
    /**
     * @var PaymentWithRelations_status|null $status The status property
    */
    private ?PaymentWithRelations_status $status = null;
    
    /**
     * @var array<PaymentStatusChange>|null $statusChanges Only in the response when the request has `include=statusChanges`.
    */
    private ?array $statusChanges = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new PaymentWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PaymentWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PaymentWithRelations {
        return new PaymentWithRelations();
    }

    /**
     * Gets the accountingSoftwareProvider property value. The accountingSoftwareProvider property
     * @return PaymentWithRelations_accountingSoftwareProvider|null
    */
    public function getAccountingSoftwareProvider(): ?PaymentWithRelations_accountingSoftwareProvider {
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
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the bankAccountTransaction property value. Only in the response when the request has `include=bankAccountTransaction`.
     * @return PaymentWithRelations_bankAccountTransaction|null
    */
    public function getBankAccountTransaction(): ?PaymentWithRelations_bankAccountTransaction {
        return $this->bankAccountTransaction;
    }

    /**
     * Gets the channel property value. The channel property
     * @return PaymentWithRelations_channel|null
    */
    public function getChannel(): ?PaymentWithRelations_channel {
        return $this->channel;
    }

    /**
     * Gets the comments property value. Only in the response when the request has `include=comments`.
     * @return array<Comment>|null
    */
    public function getComments(): ?array {
        return $this->comments;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. Only in the response when the request has `include=createdBy`.
     * @return PaymentWithRelations_createdBy|null
    */
    public function getCreatedBy(): ?PaymentWithRelations_createdBy {
        return $this->createdBy;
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
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return PaymentWithRelations_customer|null
    */
    public function getCustomer(): ?PaymentWithRelations_customer {
        return $this->customer;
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
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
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
            'accountingSoftwareProvider' => fn(ParseNode $n) => $o->setAccountingSoftwareProvider($n->getEnumValue(PaymentWithRelations_accountingSoftwareProvider::class)),
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'amountRefunded' => fn(ParseNode $n) => $o->setAmountRefunded($n->getFloatValue()),
            'amountRemaining' => fn(ParseNode $n) => $o->setAmountRemaining($n->getFloatValue()),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'bankAccountTransaction' => fn(ParseNode $n) => $o->setBankAccountTransaction($n->getObjectValue([PaymentWithRelations_bankAccountTransaction::class, 'createFromDiscriminatorValue'])),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(PaymentWithRelations_channel::class)),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getCollectionOfObjectValues([Comment::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getObjectValue([PaymentWithRelations_createdBy::class, 'createFromDiscriminatorValue'])),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([PaymentWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'delayUntil' => fn(ParseNode $n) => $o->setDelayUntil($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'errorMessageTranslationKey' => fn(ParseNode $n) => $o->setErrorMessageTranslationKey($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getObjectValue([PaymentWithRelations_invoice::class, 'createFromDiscriminatorValue'])),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'mandate' => fn(ParseNode $n) => $o->setMandate($n->getObjectValue([PaymentWithRelations_mandate::class, 'createFromDiscriminatorValue'])),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(PaymentWithRelations_method::class)),
            'notificationDeliveries' => fn(ParseNode $n) => $o->setNotificationDeliveries($n->getCollectionOfObjectValues([NotificationDelivery::class, 'createFromDiscriminatorValue'])),
            'paidAt' => fn(ParseNode $n) => $o->setPaidAt($n->getDateTimeValue()),
            'paymentGroup' => fn(ParseNode $n) => $o->setPaymentGroup($n->getObjectValue([PaymentWithRelations_paymentGroup::class, 'createFromDiscriminatorValue'])),
            'paymentGroupId' => fn(ParseNode $n) => $o->setPaymentGroupId($n->getStringValue()),
            'paymentReport' => fn(ParseNode $n) => $o->setPaymentReport($n->getObjectValue([PaymentWithRelations_paymentReport::class, 'createFromDiscriminatorValue'])),
            'paymentReportId' => fn(ParseNode $n) => $o->setPaymentReportId($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(PaymentWithRelations_provider::class)),
            'reference' => fn(ParseNode $n) => $o->setReference($n->getStringValue()),
            'setupMandate' => fn(ParseNode $n) => $o->setSetupMandate($n->getObjectValue([PaymentWithRelations_setupMandate::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PaymentWithRelations_status::class)),
            'statusChanges' => fn(ParseNode $n) => $o->setStatusChanges($n->getCollectionOfObjectValues([PaymentStatusChange::class, 'createFromDiscriminatorValue'])),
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
     * Gets the invoice property value. Only in the response when the request has `include=invoice`.
     * @return PaymentWithRelations_invoice|null
    */
    public function getInvoice(): ?PaymentWithRelations_invoice {
        return $this->invoice;
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the mandate property value. Only in the response when the request has `include=mandate`.
     * @return PaymentWithRelations_mandate|null
    */
    public function getMandate(): ?PaymentWithRelations_mandate {
        return $this->mandate;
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
     * @return PaymentWithRelations_method|null
    */
    public function getMethod(): ?PaymentWithRelations_method {
        return $this->method;
    }

    /**
     * Gets the notificationDeliveries property value. Only in the response when the request has `include=notificationDeliveries`.
     * @return array<NotificationDelivery>|null
    */
    public function getNotificationDeliveries(): ?array {
        return $this->notificationDeliveries;
    }

    /**
     * Gets the paidAt property value. The paidAt property
     * @return DateTime|null
    */
    public function getPaidAt(): ?DateTime {
        return $this->paidAt;
    }

    /**
     * Gets the paymentGroup property value. Only in the response when the request has `include=paymentGroup`.
     * @return PaymentWithRelations_paymentGroup|null
    */
    public function getPaymentGroup(): ?PaymentWithRelations_paymentGroup {
        return $this->paymentGroup;
    }

    /**
     * Gets the paymentGroupId property value. The paymentGroupId property
     * @return string|null
    */
    public function getPaymentGroupId(): ?string {
        return $this->paymentGroupId;
    }

    /**
     * Gets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @return PaymentWithRelations_paymentReport|null
    */
    public function getPaymentReport(): ?PaymentWithRelations_paymentReport {
        return $this->paymentReport;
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
     * @return PaymentWithRelations_provider|null
    */
    public function getProvider(): ?PaymentWithRelations_provider {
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
     * Gets the setupMandate property value. Only in the response when the request has `include=setupMandate`.
     * @return PaymentWithRelations_setupMandate|null
    */
    public function getSetupMandate(): ?PaymentWithRelations_setupMandate {
        return $this->setupMandate;
    }

    /**
     * Gets the status property value. The status property
     * @return PaymentWithRelations_status|null
    */
    public function getStatus(): ?PaymentWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the statusChanges property value. Only in the response when the request has `include=statusChanges`.
     * @return array<PaymentStatusChange>|null
    */
    public function getStatusChanges(): ?array {
        return $this->statusChanges;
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
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeObjectValue('bankAccountTransaction', $this->getBankAccountTransaction());
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeCollectionOfObjectValues('comments', $this->getComments());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeDateTimeValue('delayUntil', $this->getDelayUntil());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('errorMessageTranslationKey', $this->getErrorMessageTranslationKey());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('invoice', $this->getInvoice());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeObjectValue('mandate', $this->getMandate());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeCollectionOfObjectValues('notificationDeliveries', $this->getNotificationDeliveries());
        $writer->writeDateTimeValue('paidAt', $this->getPaidAt());
        $writer->writeObjectValue('paymentGroup', $this->getPaymentGroup());
        $writer->writeStringValue('paymentGroupId', $this->getPaymentGroupId());
        $writer->writeObjectValue('paymentReport', $this->getPaymentReport());
        $writer->writeStringValue('paymentReportId', $this->getPaymentReportId());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeStringValue('reference', $this->getReference());
        $writer->writeObjectValue('setupMandate', $this->getSetupMandate());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfObjectValues('statusChanges', $this->getStatusChanges());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountingSoftwareProvider property value. The accountingSoftwareProvider property
     * @param PaymentWithRelations_accountingSoftwareProvider|null $value Value to set for the accountingSoftwareProvider property.
    */
    public function setAccountingSoftwareProvider(?PaymentWithRelations_accountingSoftwareProvider $value): void {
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
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the bankAccountTransaction property value. Only in the response when the request has `include=bankAccountTransaction`.
     * @param PaymentWithRelations_bankAccountTransaction|null $value Value to set for the bankAccountTransaction property.
    */
    public function setBankAccountTransaction(?PaymentWithRelations_bankAccountTransaction $value): void {
        $this->bankAccountTransaction = $value;
    }

    /**
     * Sets the channel property value. The channel property
     * @param PaymentWithRelations_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?PaymentWithRelations_channel $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the comments property value. Only in the response when the request has `include=comments`.
     * @param array<Comment>|null $value Value to set for the comments property.
    */
    public function setComments(?array $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. Only in the response when the request has `include=createdBy`.
     * @param PaymentWithRelations_createdBy|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?PaymentWithRelations_createdBy $value): void {
        $this->createdBy = $value;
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
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param PaymentWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?PaymentWithRelations_customer $value): void {
        $this->customer = $value;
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
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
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
     * Sets the invoice property value. Only in the response when the request has `include=invoice`.
     * @param PaymentWithRelations_invoice|null $value Value to set for the invoice property.
    */
    public function setInvoice(?PaymentWithRelations_invoice $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the mandate property value. Only in the response when the request has `include=mandate`.
     * @param PaymentWithRelations_mandate|null $value Value to set for the mandate property.
    */
    public function setMandate(?PaymentWithRelations_mandate $value): void {
        $this->mandate = $value;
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
     * @param PaymentWithRelations_method|null $value Value to set for the method property.
    */
    public function setMethod(?PaymentWithRelations_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the notificationDeliveries property value. Only in the response when the request has `include=notificationDeliveries`.
     * @param array<NotificationDelivery>|null $value Value to set for the notificationDeliveries property.
    */
    public function setNotificationDeliveries(?array $value): void {
        $this->notificationDeliveries = $value;
    }

    /**
     * Sets the paidAt property value. The paidAt property
     * @param DateTime|null $value Value to set for the paidAt property.
    */
    public function setPaidAt(?DateTime $value): void {
        $this->paidAt = $value;
    }

    /**
     * Sets the paymentGroup property value. Only in the response when the request has `include=paymentGroup`.
     * @param PaymentWithRelations_paymentGroup|null $value Value to set for the paymentGroup property.
    */
    public function setPaymentGroup(?PaymentWithRelations_paymentGroup $value): void {
        $this->paymentGroup = $value;
    }

    /**
     * Sets the paymentGroupId property value. The paymentGroupId property
     * @param string|null $value Value to set for the paymentGroupId property.
    */
    public function setPaymentGroupId(?string $value): void {
        $this->paymentGroupId = $value;
    }

    /**
     * Sets the paymentReport property value. Only in the response when the request has `include=paymentReport`.
     * @param PaymentWithRelations_paymentReport|null $value Value to set for the paymentReport property.
    */
    public function setPaymentReport(?PaymentWithRelations_paymentReport $value): void {
        $this->paymentReport = $value;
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
     * @param PaymentWithRelations_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?PaymentWithRelations_provider $value): void {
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
     * Sets the setupMandate property value. Only in the response when the request has `include=setupMandate`.
     * @param PaymentWithRelations_setupMandate|null $value Value to set for the setupMandate property.
    */
    public function setSetupMandate(?PaymentWithRelations_setupMandate $value): void {
        $this->setupMandate = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PaymentWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?PaymentWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the statusChanges property value. Only in the response when the request has `include=statusChanges`.
     * @param array<PaymentStatusChange>|null $value Value to set for the statusChanges property.
    */
    public function setStatusChanges(?array $value): void {
        $this->statusChanges = $value;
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
