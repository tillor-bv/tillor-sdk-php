<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists all invoices in the system with pagination support.
*/
class InvoicesRequestBuilderGetQueryParameters 
{
    /**
     * @var float|null $amountOutstanding 
    */
    public ?float $amountOutstanding = null;
    
    /**
     * @var float|null $amountPaid 
    */
    public ?float $amountPaid = null;
    
    /**
     * @var float|null $amountSubtotal 
    */
    public ?float $amountSubtotal = null;
    
    /**
     * @var float|null $amountTax 
    */
    public ?float $amountTax = null;
    
    /**
     * @var float|null $amountTotal 
    */
    public ?float $amountTotal = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $bookedById 
    */
    public ?string $bookedById = null;
    
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $currency 
    */
    public ?string $currency = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $customerType 
    */
    public ?string $customerType = null;
    
    /**
     * @var string|null $displayId 
    */
    public ?string $displayId = null;
    
    /**
     * @var string|null $dueDate 
    */
    public ?string $dueDate = null;
    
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
     * @var bool|null $excludeFromAutomatedReminders 
    */
    public ?bool $excludeFromAutomatedReminders = null;
    
    /**
     * @var string|null $excludeFromAutomatedRemindersUntil 
    */
    public ?string $excludeFromAutomatedRemindersUntil = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasBookedBy 
    */
    public ?bool $hasBookedBy = null;
    
    /**
     * @var bool|null $hasComments 
    */
    public ?bool $hasComments = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasItems 
    */
    public ?bool $hasItems = null;
    
    /**
     * @var bool|null $hasMandate 
    */
    public ?bool $hasMandate = null;
    
    /**
     * @var bool|null $hasMeterConsumptionBatches 
    */
    public ?bool $hasMeterConsumptionBatches = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoBookedBy 
    */
    public ?bool $hasNoBookedBy = null;
    
    /**
     * @var bool|null $hasNoComments 
    */
    public ?bool $hasNoComments = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoItems 
    */
    public ?bool $hasNoItems = null;
    
    /**
     * @var bool|null $hasNoMandate 
    */
    public ?bool $hasNoMandate = null;
    
    /**
     * @var bool|null $hasNoMeterConsumptionBatches 
    */
    public ?bool $hasNoMeterConsumptionBatches = null;
    
    /**
     * @var bool|null $hasNoNotificationDeliveries 
    */
    public ?bool $hasNoNotificationDeliveries = null;
    
    /**
     * @var bool|null $hasNoPaymentGroups 
    */
    public ?bool $hasNoPaymentGroups = null;
    
    /**
     * @var bool|null $hasNoPayments 
    */
    public ?bool $hasNoPayments = null;
    
    /**
     * @var bool|null $hasNoPrintQueueJobs 
    */
    public ?bool $hasNoPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasNoReservationGroups 
    */
    public ?bool $hasNoReservationGroups = null;
    
    /**
     * @var bool|null $hasNoReservations 
    */
    public ?bool $hasNoReservations = null;
    
    /**
     * @var bool|null $hasNoReversalInvoices 
    */
    public ?bool $hasNoReversalInvoices = null;
    
    /**
     * @var bool|null $hasNoReversedFromInvoice 
    */
    public ?bool $hasNoReversedFromInvoice = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasNotificationDeliveries 
    */
    public ?bool $hasNotificationDeliveries = null;
    
    /**
     * @var bool|null $hasOutstandingBalance 
    */
    public ?bool $hasOutstandingBalance = null;
    
    /**
     * @var bool|null $hasPaymentGroups 
    */
    public ?bool $hasPaymentGroups = null;
    
    /**
     * @var bool|null $hasPayments 
    */
    public ?bool $hasPayments = null;
    
    /**
     * @var bool|null $hasPrintQueueJobs 
    */
    public ?bool $hasPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasReservationGroups 
    */
    public ?bool $hasReservationGroups = null;
    
    /**
     * @var bool|null $hasReservations 
    */
    public ?bool $hasReservations = null;
    
    /**
     * @var bool|null $hasReversalInvoices 
    */
    public ?bool $hasReversalInvoices = null;
    
    /**
     * @var bool|null $hasReversedFromInvoice 
    */
    public ?bool $hasReversedFromInvoice = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var string|null $internalNote 
    */
    public ?string $internalNote = null;
    
    /**
     * @var string|null $invoiceDate 
    */
    public ?string $invoiceDate = null;
    
    /**
     * @var string|null $itemId 
    */
    public ?string $itemId = null;
    
    /**
     * @var int|null $lastReminderMinDaysAgo 
    */
    public ?int $lastReminderMinDaysAgo = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $mandateCollectionScheduledAt 
    */
    public ?string $mandateCollectionScheduledAt = null;
    
    /**
     * @var string|null $mandateId 
    */
    public ?string $mandateId = null;
    
    /**
     * @var string|null $meterConsumptionBatchId 
    */
    public ?string $meterConsumptionBatchId = null;
    
    /**
     * @var string|null $note 
    */
    public ?string $note = null;
    
    /**
     * @var string|null $notificationDeliveryId 
    */
    public ?string $notificationDeliveryId = null;
    
    /**
     * @var string|null $originalDisplayId 
    */
    public ?string $originalDisplayId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paidDate 
    */
    public ?string $paidDate = null;
    
    /**
     * @var string|null $paymentGroupId 
    */
    public ?string $paymentGroupId = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
    /**
     * @var string|null $paymentStatus 
    */
    public ?string $paymentStatus = null;
    
    /**
     * @var string|null $peppolDocumentId 
    */
    public ?string $peppolDocumentId = null;
    
    /**
     * @var string|null $peppolProvider 
    */
    public ?string $peppolProvider = null;
    
    /**
     * @var string|null $peppolUblFolder 
    */
    public ?string $peppolUblFolder = null;
    
    /**
     * @var string|null $peppolUblKey 
    */
    public ?string $peppolUblKey = null;
    
    /**
     * @var string|null $printQueueJobId 
    */
    public ?string $printQueueJobId = null;
    
    /**
     * @var string|null $productId 
    */
    public ?string $productId = null;
    
    /**
     * @var string|null $reservationGroupId 
    */
    public ?string $reservationGroupId = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
    /**
     * @var string|null $reversalInvoiceId 
    */
    public ?string $reversalInvoiceId = null;
    
    /**
     * @var string|null $reversedFromInvoiceId 
    */
    public ?string $reversedFromInvoiceId = null;
    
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
     * @var string|null $structuredCommunication 
    */
    public ?string $structuredCommunication = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $type 
    */
    public ?string $type = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new InvoicesRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?float $amountOutstanding = null, ?float $amountPaid = null, ?float $amountSubtotal = null, ?float $amountTax = null, ?float $amountTotal = null, ?string $auditLogId = null, ?string $bookedById = null, ?string $commentId = null, ?string $createdAt = null, ?string $currency = null, ?string $customerId = null, ?string $customerType = null, ?string $displayId = null, ?string $dueDate = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $excludeFromAutomatedReminders = null, ?string $excludeFromAutomatedRemindersUntil = null, ?bool $hasAuditLogs = null, ?bool $hasBookedBy = null, ?bool $hasComments = null, ?bool $hasEventLogs = null, ?bool $hasItems = null, ?bool $hasMandate = null, ?bool $hasMeterConsumptionBatches = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoBookedBy = null, ?bool $hasNoComments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoItems = null, ?bool $hasNoMandate = null, ?bool $hasNoMeterConsumptionBatches = null, ?bool $hasNoNotificationDeliveries = null, ?bool $hasNoPaymentGroups = null, ?bool $hasNoPayments = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasNoReservationGroups = null, ?bool $hasNoReservations = null, ?bool $hasNoReversalInvoices = null, ?bool $hasNoReversedFromInvoice = null, ?bool $hasNoTasks = null, ?bool $hasNotificationDeliveries = null, ?bool $hasOutstandingBalance = null, ?bool $hasPaymentGroups = null, ?bool $hasPayments = null, ?bool $hasPrintQueueJobs = null, ?bool $hasReservationGroups = null, ?bool $hasReservations = null, ?bool $hasReversalInvoices = null, ?bool $hasReversedFromInvoice = null, ?bool $hasTasks = null, ?string $internalNote = null, ?string $invoiceDate = null, ?string $itemId = null, ?int $lastReminderMinDaysAgo = null, ?int $limit = null, ?string $mandateCollectionScheduledAt = null, ?string $mandateId = null, ?string $meterConsumptionBatchId = null, ?string $note = null, ?string $notificationDeliveryId = null, ?string $originalDisplayId = null, ?int $page = null, ?string $paidDate = null, ?string $paymentGroupId = null, ?string $paymentId = null, ?string $paymentStatus = null, ?string $peppolDocumentId = null, ?string $peppolProvider = null, ?string $peppolUblFolder = null, ?string $peppolUblKey = null, ?string $printQueueJobId = null, ?string $productId = null, ?string $reservationGroupId = null, ?string $reservationId = null, ?string $reversalInvoiceId = null, ?string $reversedFromInvoiceId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $structuredCommunication = null, ?string $taskId = null, ?string $type = null, ?string $updatedAt = null) {
        $this->amountOutstanding = $amountOutstanding;
        $this->amountPaid = $amountPaid;
        $this->amountSubtotal = $amountSubtotal;
        $this->amountTax = $amountTax;
        $this->amountTotal = $amountTotal;
        $this->auditLogId = $auditLogId;
        $this->bookedById = $bookedById;
        $this->commentId = $commentId;
        $this->createdAt = $createdAt;
        $this->currency = $currency;
        $this->customerId = $customerId;
        $this->customerType = $customerType;
        $this->displayId = $displayId;
        $this->dueDate = $dueDate;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->excludeFromAutomatedReminders = $excludeFromAutomatedReminders;
        $this->excludeFromAutomatedRemindersUntil = $excludeFromAutomatedRemindersUntil;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasBookedBy = $hasBookedBy;
        $this->hasComments = $hasComments;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasItems = $hasItems;
        $this->hasMandate = $hasMandate;
        $this->hasMeterConsumptionBatches = $hasMeterConsumptionBatches;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoBookedBy = $hasNoBookedBy;
        $this->hasNoComments = $hasNoComments;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoItems = $hasNoItems;
        $this->hasNoMandate = $hasNoMandate;
        $this->hasNoMeterConsumptionBatches = $hasNoMeterConsumptionBatches;
        $this->hasNoNotificationDeliveries = $hasNoNotificationDeliveries;
        $this->hasNoPaymentGroups = $hasNoPaymentGroups;
        $this->hasNoPayments = $hasNoPayments;
        $this->hasNoPrintQueueJobs = $hasNoPrintQueueJobs;
        $this->hasNoReservationGroups = $hasNoReservationGroups;
        $this->hasNoReservations = $hasNoReservations;
        $this->hasNoReversalInvoices = $hasNoReversalInvoices;
        $this->hasNoReversedFromInvoice = $hasNoReversedFromInvoice;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasNotificationDeliveries = $hasNotificationDeliveries;
        $this->hasOutstandingBalance = $hasOutstandingBalance;
        $this->hasPaymentGroups = $hasPaymentGroups;
        $this->hasPayments = $hasPayments;
        $this->hasPrintQueueJobs = $hasPrintQueueJobs;
        $this->hasReservationGroups = $hasReservationGroups;
        $this->hasReservations = $hasReservations;
        $this->hasReversalInvoices = $hasReversalInvoices;
        $this->hasReversedFromInvoice = $hasReversedFromInvoice;
        $this->hasTasks = $hasTasks;
        $this->internalNote = $internalNote;
        $this->invoiceDate = $invoiceDate;
        $this->itemId = $itemId;
        $this->lastReminderMinDaysAgo = $lastReminderMinDaysAgo;
        $this->limit = $limit;
        $this->mandateCollectionScheduledAt = $mandateCollectionScheduledAt;
        $this->mandateId = $mandateId;
        $this->meterConsumptionBatchId = $meterConsumptionBatchId;
        $this->note = $note;
        $this->notificationDeliveryId = $notificationDeliveryId;
        $this->originalDisplayId = $originalDisplayId;
        $this->page = $page;
        $this->paidDate = $paidDate;
        $this->paymentGroupId = $paymentGroupId;
        $this->paymentId = $paymentId;
        $this->paymentStatus = $paymentStatus;
        $this->peppolDocumentId = $peppolDocumentId;
        $this->peppolProvider = $peppolProvider;
        $this->peppolUblFolder = $peppolUblFolder;
        $this->peppolUblKey = $peppolUblKey;
        $this->printQueueJobId = $printQueueJobId;
        $this->productId = $productId;
        $this->reservationGroupId = $reservationGroupId;
        $this->reservationId = $reservationId;
        $this->reversalInvoiceId = $reversalInvoiceId;
        $this->reversedFromInvoiceId = $reversedFromInvoiceId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->structuredCommunication = $structuredCommunication;
        $this->taskId = $taskId;
        $this->type = $type;
        $this->updatedAt = $updatedAt;
    }

}
