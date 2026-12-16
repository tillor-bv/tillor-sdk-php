<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists all payment reports with filtering, sorting, and pagination.
*/
class PaymentReportsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $bankAccountTransactionId 
    */
    public ?string $bankAccountTransactionId = null;
    
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $displayId 
    */
    public ?string $displayId = null;
    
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
     * @var bool|null $hasBankAccountTransactions 
    */
    public ?bool $hasBankAccountTransactions = null;
    
    /**
     * @var bool|null $hasComments 
    */
    public ?bool $hasComments = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNoBankAccountTransactions 
    */
    public ?bool $hasNoBankAccountTransactions = null;
    
    /**
     * @var bool|null $hasNoComments 
    */
    public ?bool $hasNoComments = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoPayments 
    */
    public ?bool $hasNoPayments = null;
    
    /**
     * @var bool|null $hasNoPrintQueueJobs 
    */
    public ?bool $hasNoPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasPayments 
    */
    public ?bool $hasPayments = null;
    
    /**
     * @var bool|null $hasPrintQueueJobs 
    */
    public ?bool $hasPrintQueueJobs = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $mollieSettlement 
    */
    public ?string $mollieSettlement = null;
    
    /**
     * @var string|null $mollieSettlementId 
    */
    public ?string $mollieSettlementId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var float|null $paymentCount 
    */
    public ?float $paymentCount = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
    /**
     * @var string|null $printQueueJobId 
    */
    public ?string $printQueueJobId = null;
    
    /**
     * @var string|null $reportDate 
    */
    public ?string $reportDate = null;
    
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
     * @var float|null $totalAmount 
    */
    public ?float $totalAmount = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new PaymentReportsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $bankAccountTransactionId 
     * @param string|null $commentId 
     * @param string|null $createdAt 
     * @param string|null $displayId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasBankAccountTransactions 
     * @param bool|null $hasComments 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoBankAccountTransactions 
     * @param bool|null $hasNoComments 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoPayments 
     * @param bool|null $hasNoPrintQueueJobs 
     * @param bool|null $hasPayments 
     * @param bool|null $hasPrintQueueJobs 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $mollieSettlement 
     * @param string|null $mollieSettlementId 
     * @param int|null $page 
     * @param float|null $paymentCount 
     * @param string|null $paymentId 
     * @param string|null $printQueueJobId 
     * @param string|null $reportDate 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param float|null $totalAmount 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $bankAccountTransactionId = null, ?string $commentId = null, ?string $createdAt = null, ?string $displayId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasBankAccountTransactions = null, ?bool $hasComments = null, ?bool $hasEventLogs = null, ?bool $hasNoBankAccountTransactions = null, ?bool $hasNoComments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoPayments = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasPayments = null, ?bool $hasPrintQueueJobs = null, ?int $limit = null, ?string $metadata = null, ?string $mollieSettlement = null, ?string $mollieSettlementId = null, ?int $page = null, ?float $paymentCount = null, ?string $paymentId = null, ?string $printQueueJobId = null, ?string $reportDate = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?float $totalAmount = null, ?string $updatedAt = null) {
        $this->bankAccountTransactionId = $bankAccountTransactionId;
        $this->commentId = $commentId;
        $this->createdAt = $createdAt;
        $this->displayId = $displayId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasBankAccountTransactions = $hasBankAccountTransactions;
        $this->hasComments = $hasComments;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoBankAccountTransactions = $hasNoBankAccountTransactions;
        $this->hasNoComments = $hasNoComments;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoPayments = $hasNoPayments;
        $this->hasNoPrintQueueJobs = $hasNoPrintQueueJobs;
        $this->hasPayments = $hasPayments;
        $this->hasPrintQueueJobs = $hasPrintQueueJobs;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->mollieSettlement = $mollieSettlement;
        $this->mollieSettlementId = $mollieSettlementId;
        $this->page = $page;
        $this->paymentCount = $paymentCount;
        $this->paymentId = $paymentId;
        $this->printQueueJobId = $printQueueJobId;
        $this->reportDate = $reportDate;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->totalAmount = $totalAmount;
        $this->updatedAt = $updatedAt;
    }

}
