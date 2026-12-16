<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists signature requests with pagination, filtering (e.g. `customerId`, `status`), search on the title or customer name and sorting.
*/
class SignatureRequestsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $completedAt 
    */
    public ?string $completedAt = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $createdById 
    */
    public ?string $createdById = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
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
     * @var string|null $fieldId 
    */
    public ?string $fieldId = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasFields 
    */
    public ?bool $hasFields = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoFields 
    */
    public ?bool $hasNoFields = null;
    
    /**
     * @var bool|null $hasNoSignedDocument 
    */
    public ?bool $hasNoSignedDocument = null;
    
    /**
     * @var bool|null $hasNoSigners 
    */
    public ?bool $hasNoSigners = null;
    
    /**
     * @var bool|null $hasSignedDocument 
    */
    public ?bool $hasSignedDocument = null;
    
    /**
     * @var bool|null $hasSigners 
    */
    public ?bool $hasSigners = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $message 
    */
    public ?string $message = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var float|null $pageCount 
    */
    public ?float $pageCount = null;
    
    /**
     * @var float|null $reminderAfterDays 
    */
    public ?float $reminderAfterDays = null;
    
    /**
     * @var string|null $sealFingerprint 
    */
    public ?string $sealFingerprint = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sentAt 
    */
    public ?string $sentAt = null;
    
    /**
     * @var string|null $signedDocumentId 
    */
    public ?string $signedDocumentId = null;
    
    /**
     * @var string|null $signedSha256 
    */
    public ?string $signedSha256 = null;
    
    /**
     * @var string|null $signerId 
    */
    public ?string $signerId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $sourceDocumentId 
    */
    public ?string $sourceDocumentId = null;
    
    /**
     * @var string|null $sourceKey 
    */
    public ?string $sourceKey = null;
    
    /**
     * @var string|null $sourceSha256 
    */
    public ?string $sourceSha256 = null;
    
    /**
     * @var string|null $stampedSha256 
    */
    public ?string $stampedSha256 = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $timestampAuthority 
    */
    public ?string $timestampAuthority = null;
    
    /**
     * @var string|null $timestampedAt 
    */
    public ?string $timestampedAt = null;
    
    /**
     * @var string|null $title 
    */
    public ?string $title = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new SignatureRequestsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $completedAt 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param string|null $customerId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $expiresAt 
     * @param string|null $fieldId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasFields 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoFields 
     * @param bool|null $hasNoSignedDocument 
     * @param bool|null $hasNoSigners 
     * @param bool|null $hasSignedDocument 
     * @param bool|null $hasSigners 
     * @param int|null $limit 
     * @param string|null $message 
     * @param int|null $page 
     * @param float|null $pageCount 
     * @param float|null $reminderAfterDays 
     * @param string|null $sealFingerprint 
     * @param string|null $search 
     * @param string|null $sentAt 
     * @param string|null $signedDocumentId 
     * @param string|null $signedSha256 
     * @param string|null $signerId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $sourceDocumentId 
     * @param string|null $sourceKey 
     * @param string|null $sourceSha256 
     * @param string|null $stampedSha256 
     * @param string|null $status 
     * @param string|null $timestampAuthority 
     * @param string|null $timestampedAt 
     * @param string|null $title 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $auditLogId = null, ?string $completedAt = null, ?string $createdAt = null, ?string $createdById = null, ?string $customerId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $expiresAt = null, ?string $fieldId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasFields = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoFields = null, ?bool $hasNoSignedDocument = null, ?bool $hasNoSigners = null, ?bool $hasSignedDocument = null, ?bool $hasSigners = null, ?int $limit = null, ?string $message = null, ?int $page = null, ?float $pageCount = null, ?float $reminderAfterDays = null, ?string $sealFingerprint = null, ?string $search = null, ?string $sentAt = null, ?string $signedDocumentId = null, ?string $signedSha256 = null, ?string $signerId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $sourceDocumentId = null, ?string $sourceKey = null, ?string $sourceSha256 = null, ?string $stampedSha256 = null, ?string $status = null, ?string $timestampAuthority = null, ?string $timestampedAt = null, ?string $title = null, ?string $updatedAt = null) {
        $this->auditLogId = $auditLogId;
        $this->completedAt = $completedAt;
        $this->createdAt = $createdAt;
        $this->createdById = $createdById;
        $this->customerId = $customerId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->expiresAt = $expiresAt;
        $this->fieldId = $fieldId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasFields = $hasFields;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoFields = $hasNoFields;
        $this->hasNoSignedDocument = $hasNoSignedDocument;
        $this->hasNoSigners = $hasNoSigners;
        $this->hasSignedDocument = $hasSignedDocument;
        $this->hasSigners = $hasSigners;
        $this->limit = $limit;
        $this->message = $message;
        $this->page = $page;
        $this->pageCount = $pageCount;
        $this->reminderAfterDays = $reminderAfterDays;
        $this->sealFingerprint = $sealFingerprint;
        $this->search = $search;
        $this->sentAt = $sentAt;
        $this->signedDocumentId = $signedDocumentId;
        $this->signedSha256 = $signedSha256;
        $this->signerId = $signerId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->sourceDocumentId = $sourceDocumentId;
        $this->sourceKey = $sourceKey;
        $this->sourceSha256 = $sourceSha256;
        $this->stampedSha256 = $stampedSha256;
        $this->status = $status;
        $this->timestampAuthority = $timestampAuthority;
        $this->timestampedAt = $timestampedAt;
        $this->title = $title;
        $this->updatedAt = $updatedAt;
    }

}
