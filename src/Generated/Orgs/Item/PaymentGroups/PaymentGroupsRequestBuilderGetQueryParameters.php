<?php

namespace Tillor\Generated\Orgs\Item\PaymentGroups;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists all payment groups with filtering, sorting, and pagination (including JSON path filters on `metadata`, e.g. `?metadata[externalKey]=...`). Pass `withStats` (e.g. `true`, `yes`, bare `?withStats`, or `withStats=`) to enrich each row with `paymentCount`, `totalAmount`, and `totalAmountRemaining` (when member refunds apply) aggregated across member payments (single member query, regardless of page size). Combine with `include=invoice` to also load the assigned invoice — both are how the PaymentGroupsTable and its row dropdown (assign when OPEN; sync eligible Mollie payments; delete when OPEN with no payments) consume this endpoint.
*/
class PaymentGroupsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $assignedAt 
    */
    public ?string $assignedAt = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $description 
    */
    public ?string $description = null;
    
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
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasInvoice 
    */
    public ?bool $hasInvoice = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoInvoice 
    */
    public ?bool $hasNoInvoice = null;
    
    /**
     * @var bool|null $hasNoPayments 
    */
    public ?bool $hasNoPayments = null;
    
    /**
     * @var bool|null $hasPayments 
    */
    public ?bool $hasPayments = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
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
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var bool|null $withStats 
    */
    public ?bool $withStats = null;
    
    /**
     * Instantiates a new PaymentGroupsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $assignedAt 
     * @param string|null $auditLogId 
     * @param string|null $createdAt 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasInvoice 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoInvoice 
     * @param bool|null $hasNoPayments 
     * @param bool|null $hasPayments 
     * @param string|null $invoiceId 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $paymentId 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $updatedAt 
     * @param bool|null $withStats 
    */
    public function __construct(?string $assignedAt = null, ?string $auditLogId = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasInvoice = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInvoice = null, ?bool $hasNoPayments = null, ?bool $hasPayments = null, ?string $invoiceId = null, ?int $limit = null, ?string $metadata = null, ?string $name = null, ?int $page = null, ?string $paymentId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null, ?bool $withStats = null) {
        $this->assignedAt = $assignedAt;
        $this->auditLogId = $auditLogId;
        $this->createdAt = $createdAt;
        $this->description = $description;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasInvoice = $hasInvoice;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoInvoice = $hasNoInvoice;
        $this->hasNoPayments = $hasNoPayments;
        $this->hasPayments = $hasPayments;
        $this->invoiceId = $invoiceId;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->name = $name;
        $this->page = $page;
        $this->paymentId = $paymentId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->updatedAt = $updatedAt;
        $this->withStats = $withStats;
    }

}
