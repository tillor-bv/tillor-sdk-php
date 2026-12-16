<?php

namespace Tillor\Generated\Orgs\Item\Payments;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists payments with filtering, sorting, pagination, optional includes, and relation-exists filters (`has{Relation}` style). Search matches Tillor payment IDs, references, descriptions, customers, and invoices. Use `cardFingerprint` for an exact match on Mollie `channelInfo.details.cardFingerprint`, `maskedNumber` for an exact match on `channelInfo.details.maskedNumber` or `cardMaskedNumber`, or pass the same values via `search`. Json path filters such as `channelInfo.details.maskedNumber` are also supported.
*/
class PaymentsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accountingSoftwareMetadata 
    */
    public ?string $accountingSoftwareMetadata = null;
    
    /**
     * @var string|null $accountingSoftwareProvider 
    */
    public ?string $accountingSoftwareProvider = null;
    
    /**
     * @var float|null $amount 
    */
    public ?float $amount = null;
    
    /**
     * @var float|null $amountRefunded 
    */
    public ?float $amountRefunded = null;
    
    /**
     * @var float|null $amountRemaining 
    */
    public ?float $amountRemaining = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $cardFingerprint 
    */
    public ?string $cardFingerprint = null;
    
    /**
     * @var string|null $channel 
    */
    public ?string $channel = null;
    
    /**
     * @var string|null $channelInfo 
    */
    public ?string $channelInfo = null;
    
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $createdById 
    */
    public ?string $createdById = null;
    
    /**
     * @var string|null $currency 
    */
    public ?string $currency = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $delayUntil 
    */
    public ?string $delayUntil = null;
    
    /**
     * @var string|null $description 
    */
    public ?string $description = null;
    
    /**
     * @var string|null $errorMessage 
    */
    public ?string $errorMessage = null;
    
    /**
     * @var string|null $errorMessageTranslationKey 
    */
    public ?string $errorMessageTranslationKey = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var string|null $expiresAt 
    */
    public ?string $expiresAt = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasComments 
    */
    public ?bool $hasComments = null;
    
    /**
     * @var bool|null $hasCreatedBy 
    */
    public ?bool $hasCreatedBy = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasInvoice 
    */
    public ?bool $hasInvoice = null;
    
    /**
     * @var bool|null $hasMandate 
    */
    public ?bool $hasMandate = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoComments 
    */
    public ?bool $hasNoComments = null;
    
    /**
     * @var bool|null $hasNoCreatedBy 
    */
    public ?bool $hasNoCreatedBy = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoInvoice 
    */
    public ?bool $hasNoInvoice = null;
    
    /**
     * @var bool|null $hasNoMandate 
    */
    public ?bool $hasNoMandate = null;
    
    /**
     * @var bool|null $hasNoNotificationDeliveries 
    */
    public ?bool $hasNoNotificationDeliveries = null;
    
    /**
     * @var bool|null $hasNoPaymentGroup 
    */
    public ?bool $hasNoPaymentGroup = null;
    
    /**
     * @var bool|null $hasNoPaymentReport 
    */
    public ?bool $hasNoPaymentReport = null;
    
    /**
     * @var bool|null $hasNoStatusChanges 
    */
    public ?bool $hasNoStatusChanges = null;
    
    /**
     * @var bool|null $hasNotificationDeliveries 
    */
    public ?bool $hasNotificationDeliveries = null;
    
    /**
     * @var bool|null $hasPaymentGroup 
    */
    public ?bool $hasPaymentGroup = null;
    
    /**
     * @var bool|null $hasPaymentReport 
    */
    public ?bool $hasPaymentReport = null;
    
    /**
     * @var bool|null $hasStatusChanges 
    */
    public ?bool $hasStatusChanges = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $mandateId 
    */
    public ?string $mandateId = null;
    
    /**
     * @var string|null $maskedNumber 
    */
    public ?string $maskedNumber = null;
    
    /**
     * @var string|null $method 
    */
    public ?string $method = null;
    
    /**
     * @var string|null $notificationDeliveryId 
    */
    public ?string $notificationDeliveryId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paidAt 
    */
    public ?string $paidAt = null;
    
    /**
     * @var string|null $paymentGroupId 
    */
    public ?string $paymentGroupId = null;
    
    /**
     * @var string|null $paymentReportId 
    */
    public ?string $paymentReportId = null;
    
    /**
     * @var string|null $provider 
    */
    public ?string $provider = null;
    
    /**
     * @var string|null $reference 
    */
    public ?string $reference = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $statusChangeId 
    */
    public ?string $statusChangeId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new PaymentsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accountingSoftwareMetadata 
     * @param string|null $accountingSoftwareProvider 
     * @param float|null $amount 
     * @param float|null $amountRefunded 
     * @param float|null $amountRemaining 
     * @param string|null $auditLogId 
     * @param string|null $cardFingerprint 
     * @param string|null $channel 
     * @param string|null $channelInfo 
     * @param string|null $commentId 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param string|null $currency 
     * @param string|null $customerId 
     * @param string|null $delayUntil 
     * @param string|null $description 
     * @param string|null $errorMessage 
     * @param string|null $errorMessageTranslationKey 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $expiresAt 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasComments 
     * @param bool|null $hasCreatedBy 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasInvoice 
     * @param bool|null $hasMandate 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoComments 
     * @param bool|null $hasNoCreatedBy 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoInvoice 
     * @param bool|null $hasNoMandate 
     * @param bool|null $hasNoNotificationDeliveries 
     * @param bool|null $hasNoPaymentGroup 
     * @param bool|null $hasNoPaymentReport 
     * @param bool|null $hasNoStatusChanges 
     * @param bool|null $hasNotificationDeliveries 
     * @param bool|null $hasPaymentGroup 
     * @param bool|null $hasPaymentReport 
     * @param bool|null $hasStatusChanges 
     * @param string|null $invoiceId 
     * @param int|null $limit 
     * @param string|null $mandateId 
     * @param string|null $maskedNumber 
     * @param string|null $method 
     * @param string|null $notificationDeliveryId 
     * @param int|null $page 
     * @param string|null $paidAt 
     * @param string|null $paymentGroupId 
     * @param string|null $paymentReportId 
     * @param string|null $provider 
     * @param string|null $reference 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $statusChangeId 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $accountingSoftwareMetadata = null, ?string $accountingSoftwareProvider = null, ?float $amount = null, ?float $amountRefunded = null, ?float $amountRemaining = null, ?string $auditLogId = null, ?string $cardFingerprint = null, ?string $channel = null, ?string $channelInfo = null, ?string $commentId = null, ?string $createdAt = null, ?string $createdById = null, ?string $currency = null, ?string $customerId = null, ?string $delayUntil = null, ?string $description = null, ?string $errorMessage = null, ?string $errorMessageTranslationKey = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $expiresAt = null, ?bool $hasAuditLogs = null, ?bool $hasComments = null, ?bool $hasCreatedBy = null, ?bool $hasCustomer = null, ?bool $hasEventLogs = null, ?bool $hasInvoice = null, ?bool $hasMandate = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoComments = null, ?bool $hasNoCreatedBy = null, ?bool $hasNoCustomer = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInvoice = null, ?bool $hasNoMandate = null, ?bool $hasNoNotificationDeliveries = null, ?bool $hasNoPaymentGroup = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoStatusChanges = null, ?bool $hasNotificationDeliveries = null, ?bool $hasPaymentGroup = null, ?bool $hasPaymentReport = null, ?bool $hasStatusChanges = null, ?string $invoiceId = null, ?int $limit = null, ?string $mandateId = null, ?string $maskedNumber = null, ?string $method = null, ?string $notificationDeliveryId = null, ?int $page = null, ?string $paidAt = null, ?string $paymentGroupId = null, ?string $paymentReportId = null, ?string $provider = null, ?string $reference = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $statusChangeId = null, ?string $updatedAt = null) {
        $this->accountingSoftwareMetadata = $accountingSoftwareMetadata;
        $this->accountingSoftwareProvider = $accountingSoftwareProvider;
        $this->amount = $amount;
        $this->amountRefunded = $amountRefunded;
        $this->amountRemaining = $amountRemaining;
        $this->auditLogId = $auditLogId;
        $this->cardFingerprint = $cardFingerprint;
        $this->channel = $channel;
        $this->channelInfo = $channelInfo;
        $this->commentId = $commentId;
        $this->createdAt = $createdAt;
        $this->createdById = $createdById;
        $this->currency = $currency;
        $this->customerId = $customerId;
        $this->delayUntil = $delayUntil;
        $this->description = $description;
        $this->errorMessage = $errorMessage;
        $this->errorMessageTranslationKey = $errorMessageTranslationKey;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->expiresAt = $expiresAt;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasComments = $hasComments;
        $this->hasCreatedBy = $hasCreatedBy;
        $this->hasCustomer = $hasCustomer;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasInvoice = $hasInvoice;
        $this->hasMandate = $hasMandate;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoComments = $hasNoComments;
        $this->hasNoCreatedBy = $hasNoCreatedBy;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoInvoice = $hasNoInvoice;
        $this->hasNoMandate = $hasNoMandate;
        $this->hasNoNotificationDeliveries = $hasNoNotificationDeliveries;
        $this->hasNoPaymentGroup = $hasNoPaymentGroup;
        $this->hasNoPaymentReport = $hasNoPaymentReport;
        $this->hasNoStatusChanges = $hasNoStatusChanges;
        $this->hasNotificationDeliveries = $hasNotificationDeliveries;
        $this->hasPaymentGroup = $hasPaymentGroup;
        $this->hasPaymentReport = $hasPaymentReport;
        $this->hasStatusChanges = $hasStatusChanges;
        $this->invoiceId = $invoiceId;
        $this->limit = $limit;
        $this->mandateId = $mandateId;
        $this->maskedNumber = $maskedNumber;
        $this->method = $method;
        $this->notificationDeliveryId = $notificationDeliveryId;
        $this->page = $page;
        $this->paidAt = $paidAt;
        $this->paymentGroupId = $paymentGroupId;
        $this->paymentReportId = $paymentReportId;
        $this->provider = $provider;
        $this->reference = $reference;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->statusChangeId = $statusChangeId;
        $this->updatedAt = $updatedAt;
    }

}
