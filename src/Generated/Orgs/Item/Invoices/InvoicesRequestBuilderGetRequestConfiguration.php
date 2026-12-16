<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class InvoicesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var InvoicesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?InvoicesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new InvoicesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param InvoicesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?InvoicesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new InvoicesRequestBuilderGetQueryParameters.
     * @param float|null $amountOutstanding 
     * @param float|null $amountPaid 
     * @param float|null $amountSubtotal 
     * @param float|null $amountTax 
     * @param float|null $amountTotal 
     * @param string|null $auditLogId 
     * @param string|null $bookedById 
     * @param string|null $commentId 
     * @param string|null $createdAt 
     * @param string|null $currency 
     * @param string|null $customerId 
     * @param string|null $customerType 
     * @param string|null $displayId 
     * @param string|null $dueDate 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $excludeFromAutomatedReminders 
     * @param string|null $excludeFromAutomatedRemindersUntil 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasBookedBy 
     * @param bool|null $hasComments 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasItems 
     * @param bool|null $hasMandate 
     * @param bool|null $hasMeterConsumptionBatches 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoBookedBy 
     * @param bool|null $hasNoComments 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoItems 
     * @param bool|null $hasNoMandate 
     * @param bool|null $hasNoMeterConsumptionBatches 
     * @param bool|null $hasNoNotificationDeliveries 
     * @param bool|null $hasNoPaymentGroups 
     * @param bool|null $hasNoPayments 
     * @param bool|null $hasNoPrintQueueJobs 
     * @param bool|null $hasNoReservationGroups 
     * @param bool|null $hasNoReservations 
     * @param bool|null $hasNoReversalInvoices 
     * @param bool|null $hasNoReversedFromInvoice 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasNotificationDeliveries 
     * @param bool|null $hasOutstandingBalance 
     * @param bool|null $hasPaymentGroups 
     * @param bool|null $hasPayments 
     * @param bool|null $hasPrintQueueJobs 
     * @param bool|null $hasReservationGroups 
     * @param bool|null $hasReservations 
     * @param bool|null $hasReversalInvoices 
     * @param bool|null $hasReversedFromInvoice 
     * @param bool|null $hasTasks 
     * @param string|null $internalNote 
     * @param string|null $invoiceDate 
     * @param string|null $itemId 
     * @param int|null $lastReminderMinDaysAgo 
     * @param int|null $limit 
     * @param string|null $mandateCollectionScheduledAt 
     * @param string|null $mandateId 
     * @param string|null $meterConsumptionBatchId 
     * @param string|null $note 
     * @param string|null $notificationDeliveryId 
     * @param string|null $originalDisplayId 
     * @param int|null $page 
     * @param string|null $paidDate 
     * @param string|null $paymentGroupId 
     * @param string|null $paymentId 
     * @param string|null $paymentStatus 
     * @param string|null $peppolDocumentId 
     * @param string|null $peppolProvider 
     * @param string|null $peppolUblFolder 
     * @param string|null $peppolUblKey 
     * @param string|null $printQueueJobId 
     * @param string|null $productId 
     * @param string|null $reservationGroupId 
     * @param string|null $reservationId 
     * @param string|null $reversalInvoiceId 
     * @param string|null $reversedFromInvoiceId 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $structuredCommunication 
     * @param string|null $taskId 
     * @param string|null $type 
     * @param string|null $updatedAt 
     * @return InvoicesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?float $amountOutstanding = null, ?float $amountPaid = null, ?float $amountSubtotal = null, ?float $amountTax = null, ?float $amountTotal = null, ?string $auditLogId = null, ?string $bookedById = null, ?string $commentId = null, ?string $createdAt = null, ?string $currency = null, ?string $customerId = null, ?string $customerType = null, ?string $displayId = null, ?string $dueDate = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $excludeFromAutomatedReminders = null, ?string $excludeFromAutomatedRemindersUntil = null, ?bool $hasAuditLogs = null, ?bool $hasBookedBy = null, ?bool $hasComments = null, ?bool $hasEventLogs = null, ?bool $hasItems = null, ?bool $hasMandate = null, ?bool $hasMeterConsumptionBatches = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoBookedBy = null, ?bool $hasNoComments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoItems = null, ?bool $hasNoMandate = null, ?bool $hasNoMeterConsumptionBatches = null, ?bool $hasNoNotificationDeliveries = null, ?bool $hasNoPaymentGroups = null, ?bool $hasNoPayments = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasNoReservationGroups = null, ?bool $hasNoReservations = null, ?bool $hasNoReversalInvoices = null, ?bool $hasNoReversedFromInvoice = null, ?bool $hasNoTasks = null, ?bool $hasNotificationDeliveries = null, ?bool $hasOutstandingBalance = null, ?bool $hasPaymentGroups = null, ?bool $hasPayments = null, ?bool $hasPrintQueueJobs = null, ?bool $hasReservationGroups = null, ?bool $hasReservations = null, ?bool $hasReversalInvoices = null, ?bool $hasReversedFromInvoice = null, ?bool $hasTasks = null, ?string $internalNote = null, ?string $invoiceDate = null, ?string $itemId = null, ?int $lastReminderMinDaysAgo = null, ?int $limit = null, ?string $mandateCollectionScheduledAt = null, ?string $mandateId = null, ?string $meterConsumptionBatchId = null, ?string $note = null, ?string $notificationDeliveryId = null, ?string $originalDisplayId = null, ?int $page = null, ?string $paidDate = null, ?string $paymentGroupId = null, ?string $paymentId = null, ?string $paymentStatus = null, ?string $peppolDocumentId = null, ?string $peppolProvider = null, ?string $peppolUblFolder = null, ?string $peppolUblKey = null, ?string $printQueueJobId = null, ?string $productId = null, ?string $reservationGroupId = null, ?string $reservationId = null, ?string $reversalInvoiceId = null, ?string $reversedFromInvoiceId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $structuredCommunication = null, ?string $taskId = null, ?string $type = null, ?string $updatedAt = null): InvoicesRequestBuilderGetQueryParameters {
        return new InvoicesRequestBuilderGetQueryParameters($amountOutstanding, $amountPaid, $amountSubtotal, $amountTax, $amountTotal, $auditLogId, $bookedById, $commentId, $createdAt, $currency, $customerId, $customerType, $displayId, $dueDate, $escapedInclude, $eventLogId, $excludeFromAutomatedReminders, $excludeFromAutomatedRemindersUntil, $hasAuditLogs, $hasBookedBy, $hasComments, $hasEventLogs, $hasItems, $hasMandate, $hasMeterConsumptionBatches, $hasNoAuditLogs, $hasNoBookedBy, $hasNoComments, $hasNoEventLogs, $hasNoItems, $hasNoMandate, $hasNoMeterConsumptionBatches, $hasNoNotificationDeliveries, $hasNoPaymentGroups, $hasNoPayments, $hasNoPrintQueueJobs, $hasNoReservationGroups, $hasNoReservations, $hasNoReversalInvoices, $hasNoReversedFromInvoice, $hasNoTasks, $hasNotificationDeliveries, $hasOutstandingBalance, $hasPaymentGroups, $hasPayments, $hasPrintQueueJobs, $hasReservationGroups, $hasReservations, $hasReversalInvoices, $hasReversedFromInvoice, $hasTasks, $internalNote, $invoiceDate, $itemId, $lastReminderMinDaysAgo, $limit, $mandateCollectionScheduledAt, $mandateId, $meterConsumptionBatchId, $note, $notificationDeliveryId, $originalDisplayId, $page, $paidDate, $paymentGroupId, $paymentId, $paymentStatus, $peppolDocumentId, $peppolProvider, $peppolUblFolder, $peppolUblKey, $printQueueJobId, $productId, $reservationGroupId, $reservationId, $reversalInvoiceId, $reversedFromInvoiceId, $search, $sortBy, $sortDir, $status, $structuredCommunication, $taskId, $type, $updatedAt);
    }

}
