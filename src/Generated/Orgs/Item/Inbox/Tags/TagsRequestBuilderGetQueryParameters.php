<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Tags;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists organization-wide inbox tags used to label conversation threads.
*/
class TagsRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $aiCanApply 
    */
    public ?bool $aiCanApply = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $color 
    */
    public ?string $color = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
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
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoThreads 
    */
    public ?bool $hasNoThreads = null;
    
    /**
     * @var bool|null $hasThreads 
    */
    public ?bool $hasThreads = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $threadId 
    */
    public ?string $threadId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new TagsRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $aiCanApply 
     * @param string|null $auditLogId 
     * @param string|null $color 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoThreads 
     * @param bool|null $hasThreads 
     * @param int|null $limit 
     * @param string|null $name 
     * @param int|null $page 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $threadId 
     * @param string|null $updatedAt 
    */
    public function __construct(?bool $aiCanApply = null, ?string $auditLogId = null, ?string $color = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoThreads = null, ?bool $hasThreads = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $threadId = null, ?string $updatedAt = null) {
        $this->aiCanApply = $aiCanApply;
        $this->auditLogId = $auditLogId;
        $this->color = $color;
        $this->createdAt = $createdAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoThreads = $hasNoThreads;
        $this->hasThreads = $hasThreads;
        $this->limit = $limit;
        $this->name = $name;
        $this->page = $page;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->threadId = $threadId;
        $this->updatedAt = $updatedAt;
    }

}
