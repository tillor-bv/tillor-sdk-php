<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists identity document scans with pagination, filtering, and sorting.
*/
class IdentityDocumentScansRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $contactId 
    */
    public ?string $contactId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $documentKind 
    */
    public ?string $documentKind = null;
    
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
     * @var float|null $fileCount 
    */
    public ?float $fileCount = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasContact 
    */
    public ?bool $hasContact = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasMatchingCustomer 
    */
    public ?bool $hasMatchingCustomer = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoContact 
    */
    public ?bool $hasNoContact = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoMatchingCustomer 
    */
    public ?bool $hasNoMatchingCustomer = null;
    
    /**
     * @var bool|null $hasNoPrintQueueJobs 
    */
    public ?bool $hasNoPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasPrintQueueJobs 
    */
    public ?bool $hasPrintQueueJobs = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var bool|null $matchingByPersonalNumber 
    */
    public ?bool $matchingByPersonalNumber = null;
    
    /**
     * @var string|null $matchingCustomerId 
    */
    public ?string $matchingCustomerId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $printQueueJobId 
    */
    public ?string $printQueueJobId = null;
    
    /**
     * @var string|null $provider 
    */
    public ?string $provider = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * Instantiates a new IdentityDocumentScansRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $contactId 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $documentKind 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param float|null $fileCount 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasContact 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasMatchingCustomer 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoContact 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoMatchingCustomer 
     * @param bool|null $hasNoPrintQueueJobs 
     * @param bool|null $hasPrintQueueJobs 
     * @param int|null $limit 
     * @param bool|null $matchingByPersonalNumber 
     * @param string|null $matchingCustomerId 
     * @param int|null $page 
     * @param string|null $printQueueJobId 
     * @param string|null $provider 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
    */
    public function __construct(?string $auditLogId = null, ?string $contactId = null, ?string $createdAt = null, ?string $customerId = null, ?string $documentKind = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?float $fileCount = null, ?bool $hasAuditLogs = null, ?bool $hasContact = null, ?bool $hasCustomer = null, ?bool $hasEventLogs = null, ?bool $hasMatchingCustomer = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoContact = null, ?bool $hasNoCustomer = null, ?bool $hasNoEventLogs = null, ?bool $hasNoMatchingCustomer = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasPrintQueueJobs = null, ?int $limit = null, ?bool $matchingByPersonalNumber = null, ?string $matchingCustomerId = null, ?int $page = null, ?string $printQueueJobId = null, ?string $provider = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null) {
        $this->auditLogId = $auditLogId;
        $this->contactId = $contactId;
        $this->createdAt = $createdAt;
        $this->customerId = $customerId;
        $this->documentKind = $documentKind;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->fileCount = $fileCount;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasContact = $hasContact;
        $this->hasCustomer = $hasCustomer;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasMatchingCustomer = $hasMatchingCustomer;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoContact = $hasNoContact;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoMatchingCustomer = $hasNoMatchingCustomer;
        $this->hasNoPrintQueueJobs = $hasNoPrintQueueJobs;
        $this->hasPrintQueueJobs = $hasPrintQueueJobs;
        $this->limit = $limit;
        $this->matchingByPersonalNumber = $matchingByPersonalNumber;
        $this->matchingCustomerId = $matchingCustomerId;
        $this->page = $page;
        $this->printQueueJobId = $printQueueJobId;
        $this->provider = $provider;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
    }

}
