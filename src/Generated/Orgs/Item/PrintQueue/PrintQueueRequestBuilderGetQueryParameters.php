<?php

namespace Tillor\Generated\Orgs\Item\PrintQueue;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists print queue jobs with pagination, filtering, and sorting. Use status and type filters to monitor pending, processing, completed, or failed jobs.
*/
class PrintQueueRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessMethodId 
    */
    public ?string $accessMethodId = null;
    
    /**
     * @var float|null $attemptCount 
    */
    public ?float $attemptCount = null;
    
    /**
     * @var string|null $claimedAt 
    */
    public ?string $claimedAt = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var float|null $dispatchRevision 
    */
    public ?float $dispatchRevision = null;
    
    /**
     * @var string|null $documentId 
    */
    public ?string $documentId = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $finishedAt 
    */
    public ?string $finishedAt = null;
    
    /**
     * @var bool|null $hasAccessMethod 
    */
    public ?bool $hasAccessMethod = null;
    
    /**
     * @var bool|null $hasDocument 
    */
    public ?bool $hasDocument = null;
    
    /**
     * @var bool|null $hasIdentityDocumentScan 
    */
    public ?bool $hasIdentityDocumentScan = null;
    
    /**
     * @var bool|null $hasInvoice 
    */
    public ?bool $hasInvoice = null;
    
    /**
     * @var bool|null $hasNoAccessMethod 
    */
    public ?bool $hasNoAccessMethod = null;
    
    /**
     * @var bool|null $hasNoDocument 
    */
    public ?bool $hasNoDocument = null;
    
    /**
     * @var bool|null $hasNoIdentityDocumentScan 
    */
    public ?bool $hasNoIdentityDocumentScan = null;
    
    /**
     * @var bool|null $hasNoInvoice 
    */
    public ?bool $hasNoInvoice = null;
    
    /**
     * @var bool|null $hasNoPaymentReport 
    */
    public ?bool $hasNoPaymentReport = null;
    
    /**
     * @var bool|null $hasNoTask 
    */
    public ?bool $hasNoTask = null;
    
    /**
     * @var bool|null $hasPaymentReport 
    */
    public ?bool $hasPaymentReport = null;
    
    /**
     * @var bool|null $hasTask 
    */
    public ?bool $hasTask = null;
    
    /**
     * @var string|null $identityDocumentScanId 
    */
    public ?string $identityDocumentScanId = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var string|null $lastError 
    */
    public ?string $lastError = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var bool|null $outcomeUncertain 
    */
    public ?bool $outcomeUncertain = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paymentReportId 
    */
    public ?string $paymentReportId = null;
    
    /**
     * @var string|null $pdfUrl 
    */
    public ?string $pdfUrl = null;
    
    /**
     * @var string|null $referenceId 
    */
    public ?string $referenceId = null;
    
    /**
     * @var string|null $scheduledAt 
    */
    public ?string $scheduledAt = null;
    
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
     * Instantiates a new PrintQueueRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accessMethodId 
     * @param float|null $attemptCount 
     * @param string|null $claimedAt 
     * @param string|null $createdAt 
     * @param float|null $dispatchRevision 
     * @param string|null $documentId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $finishedAt 
     * @param bool|null $hasAccessMethod 
     * @param bool|null $hasDocument 
     * @param bool|null $hasIdentityDocumentScan 
     * @param bool|null $hasInvoice 
     * @param bool|null $hasNoAccessMethod 
     * @param bool|null $hasNoDocument 
     * @param bool|null $hasNoIdentityDocumentScan 
     * @param bool|null $hasNoInvoice 
     * @param bool|null $hasNoPaymentReport 
     * @param bool|null $hasNoTask 
     * @param bool|null $hasPaymentReport 
     * @param bool|null $hasTask 
     * @param string|null $identityDocumentScanId 
     * @param string|null $invoiceId 
     * @param string|null $lastError 
     * @param int|null $limit 
     * @param bool|null $outcomeUncertain 
     * @param int|null $page 
     * @param string|null $paymentReportId 
     * @param string|null $pdfUrl 
     * @param string|null $referenceId 
     * @param string|null $scheduledAt 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $taskId 
     * @param string|null $type 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $accessMethodId = null, ?float $attemptCount = null, ?string $claimedAt = null, ?string $createdAt = null, ?float $dispatchRevision = null, ?string $documentId = null, ?array $escapedInclude = null, ?string $finishedAt = null, ?bool $hasAccessMethod = null, ?bool $hasDocument = null, ?bool $hasIdentityDocumentScan = null, ?bool $hasInvoice = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoDocument = null, ?bool $hasNoIdentityDocumentScan = null, ?bool $hasNoInvoice = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoTask = null, ?bool $hasPaymentReport = null, ?bool $hasTask = null, ?string $identityDocumentScanId = null, ?string $invoiceId = null, ?string $lastError = null, ?int $limit = null, ?bool $outcomeUncertain = null, ?int $page = null, ?string $paymentReportId = null, ?string $pdfUrl = null, ?string $referenceId = null, ?string $scheduledAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $taskId = null, ?string $type = null, ?string $updatedAt = null) {
        $this->accessMethodId = $accessMethodId;
        $this->attemptCount = $attemptCount;
        $this->claimedAt = $claimedAt;
        $this->createdAt = $createdAt;
        $this->dispatchRevision = $dispatchRevision;
        $this->documentId = $documentId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->finishedAt = $finishedAt;
        $this->hasAccessMethod = $hasAccessMethod;
        $this->hasDocument = $hasDocument;
        $this->hasIdentityDocumentScan = $hasIdentityDocumentScan;
        $this->hasInvoice = $hasInvoice;
        $this->hasNoAccessMethod = $hasNoAccessMethod;
        $this->hasNoDocument = $hasNoDocument;
        $this->hasNoIdentityDocumentScan = $hasNoIdentityDocumentScan;
        $this->hasNoInvoice = $hasNoInvoice;
        $this->hasNoPaymentReport = $hasNoPaymentReport;
        $this->hasNoTask = $hasNoTask;
        $this->hasPaymentReport = $hasPaymentReport;
        $this->hasTask = $hasTask;
        $this->identityDocumentScanId = $identityDocumentScanId;
        $this->invoiceId = $invoiceId;
        $this->lastError = $lastError;
        $this->limit = $limit;
        $this->outcomeUncertain = $outcomeUncertain;
        $this->page = $page;
        $this->paymentReportId = $paymentReportId;
        $this->pdfUrl = $pdfUrl;
        $this->referenceId = $referenceId;
        $this->scheduledAt = $scheduledAt;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->taskId = $taskId;
        $this->type = $type;
        $this->updatedAt = $updatedAt;
    }

}
