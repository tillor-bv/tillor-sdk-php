<?php

namespace Tillor\Generated\Orgs\Item\Documents;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists documents with pagination, filtering, and sorting.
*/
class DocumentsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $contentType 
    */
    public ?string $contentType = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $customFields 
    */
    public ?string $customFields = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $etag 
    */
    public ?string $etag = null;
    
    /**
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var string|null $extension 
    */
    public ?string $extension = null;
    
    /**
     * @var string|null $externalId 
    */
    public ?string $externalId = null;
    
    /**
     * @var string|null $filename 
    */
    public ?string $filename = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoPrintQueueJobs 
    */
    public ?bool $hasNoPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasNoSignatureRequestSources 
    */
    public ?bool $hasNoSignatureRequestSources = null;
    
    /**
     * @var bool|null $hasPrintQueueJobs 
    */
    public ?bool $hasPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasSignatureRequestSources 
    */
    public ?bool $hasSignatureRequestSources = null;
    
    /**
     * @var string|null $key 
    */
    public ?string $key = null;
    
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
     * @var string|null $previewKey 
    */
    public ?string $previewKey = null;
    
    /**
     * @var string|null $printQueueJobId 
    */
    public ?string $printQueueJobId = null;
    
    /**
     * @var string|null $sha256 
    */
    public ?string $sha256 = null;
    
    /**
     * @var string|null $signatureRequestSourceId 
    */
    public ?string $signatureRequestSourceId = null;
    
    /**
     * @var string|null $size 
    */
    public ?string $size = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $source 
    */
    public ?string $source = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $storageClass 
    */
    public ?string $storageClass = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $userMetadata 
    */
    public ?string $userMetadata = null;
    
    /**
     * @var string|null $versionId 
    */
    public ?string $versionId = null;
    
    /**
     * Instantiates a new DocumentsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $contentType 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $customFields 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $etag 
     * @param string|null $eventLogId 
     * @param string|null $extension 
     * @param string|null $externalId 
     * @param string|null $filename 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoPrintQueueJobs 
     * @param bool|null $hasNoSignatureRequestSources 
     * @param bool|null $hasPrintQueueJobs 
     * @param bool|null $hasSignatureRequestSources 
     * @param string|null $key 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $previewKey 
     * @param string|null $printQueueJobId 
     * @param string|null $sha256 
     * @param string|null $signatureRequestSourceId 
     * @param string|null $size 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $source 
     * @param string|null $status 
     * @param string|null $storageClass 
     * @param string|null $updatedAt 
     * @param string|null $userMetadata 
     * @param string|null $versionId 
    */
    public function __construct(?string $auditLogId = null, ?string $contentType = null, ?string $createdAt = null, ?string $customerId = null, ?string $customFields = null, ?array $escapedInclude = null, ?string $etag = null, ?string $eventLogId = null, ?string $extension = null, ?string $externalId = null, ?string $filename = null, ?bool $hasAuditLogs = null, ?bool $hasCustomer = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoCustomer = null, ?bool $hasNoEventLogs = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasNoSignatureRequestSources = null, ?bool $hasPrintQueueJobs = null, ?bool $hasSignatureRequestSources = null, ?string $key = null, ?int $limit = null, ?string $metadata = null, ?string $name = null, ?int $page = null, ?string $previewKey = null, ?string $printQueueJobId = null, ?string $sha256 = null, ?string $signatureRequestSourceId = null, ?string $size = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $status = null, ?string $storageClass = null, ?string $updatedAt = null, ?string $userMetadata = null, ?string $versionId = null) {
        $this->auditLogId = $auditLogId;
        $this->contentType = $contentType;
        $this->createdAt = $createdAt;
        $this->customerId = $customerId;
        $this->customFields = $customFields;
        $this->escapedInclude = $escapedInclude?? [];
        $this->etag = $etag;
        $this->eventLogId = $eventLogId;
        $this->extension = $extension;
        $this->externalId = $externalId;
        $this->filename = $filename;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasCustomer = $hasCustomer;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoPrintQueueJobs = $hasNoPrintQueueJobs;
        $this->hasNoSignatureRequestSources = $hasNoSignatureRequestSources;
        $this->hasPrintQueueJobs = $hasPrintQueueJobs;
        $this->hasSignatureRequestSources = $hasSignatureRequestSources;
        $this->key = $key;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->name = $name;
        $this->page = $page;
        $this->previewKey = $previewKey;
        $this->printQueueJobId = $printQueueJobId;
        $this->sha256 = $sha256;
        $this->signatureRequestSourceId = $signatureRequestSourceId;
        $this->size = $size;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->source = $source;
        $this->status = $status;
        $this->storageClass = $storageClass;
        $this->updatedAt = $updatedAt;
        $this->userMetadata = $userMetadata;
        $this->versionId = $versionId;
    }

}
