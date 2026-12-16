<?php

namespace Tillor\Generated\Orgs\Item\Payments;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PaymentsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PaymentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PaymentsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PaymentsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PaymentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PaymentsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PaymentsRequestBuilderGetQueryParameters.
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
     * @return PaymentsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accountingSoftwareMetadata = null, ?string $accountingSoftwareProvider = null, ?float $amount = null, ?float $amountRefunded = null, ?float $amountRemaining = null, ?string $auditLogId = null, ?string $cardFingerprint = null, ?string $channel = null, ?string $channelInfo = null, ?string $commentId = null, ?string $createdAt = null, ?string $createdById = null, ?string $currency = null, ?string $customerId = null, ?string $delayUntil = null, ?string $description = null, ?string $errorMessage = null, ?string $errorMessageTranslationKey = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $expiresAt = null, ?bool $hasAuditLogs = null, ?bool $hasComments = null, ?bool $hasCreatedBy = null, ?bool $hasCustomer = null, ?bool $hasEventLogs = null, ?bool $hasInvoice = null, ?bool $hasMandate = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoComments = null, ?bool $hasNoCreatedBy = null, ?bool $hasNoCustomer = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInvoice = null, ?bool $hasNoMandate = null, ?bool $hasNoNotificationDeliveries = null, ?bool $hasNoPaymentGroup = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoStatusChanges = null, ?bool $hasNotificationDeliveries = null, ?bool $hasPaymentGroup = null, ?bool $hasPaymentReport = null, ?bool $hasStatusChanges = null, ?string $invoiceId = null, ?int $limit = null, ?string $mandateId = null, ?string $maskedNumber = null, ?string $method = null, ?string $notificationDeliveryId = null, ?int $page = null, ?string $paidAt = null, ?string $paymentGroupId = null, ?string $paymentReportId = null, ?string $provider = null, ?string $reference = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $statusChangeId = null, ?string $updatedAt = null): PaymentsRequestBuilderGetQueryParameters {
        return new PaymentsRequestBuilderGetQueryParameters($accountingSoftwareMetadata, $accountingSoftwareProvider, $amount, $amountRefunded, $amountRemaining, $auditLogId, $cardFingerprint, $channel, $channelInfo, $commentId, $createdAt, $createdById, $currency, $customerId, $delayUntil, $description, $errorMessage, $errorMessageTranslationKey, $escapedInclude, $eventLogId, $expiresAt, $hasAuditLogs, $hasComments, $hasCreatedBy, $hasCustomer, $hasEventLogs, $hasInvoice, $hasMandate, $hasNoAuditLogs, $hasNoComments, $hasNoCreatedBy, $hasNoCustomer, $hasNoEventLogs, $hasNoInvoice, $hasNoMandate, $hasNoNotificationDeliveries, $hasNoPaymentGroup, $hasNoPaymentReport, $hasNoStatusChanges, $hasNotificationDeliveries, $hasPaymentGroup, $hasPaymentReport, $hasStatusChanges, $invoiceId, $limit, $mandateId, $maskedNumber, $method, $notificationDeliveryId, $page, $paidAt, $paymentGroupId, $paymentReportId, $provider, $reference, $search, $sortBy, $sortDir, $status, $statusChangeId, $updatedAt);
    }

}
