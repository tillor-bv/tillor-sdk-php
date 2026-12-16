<?php

namespace Tillor\Generated\Orgs\Item\StaffGroups;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists colleague groups and their members.
*/
class StaffGroupsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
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
     * @var bool|null $hasMembers 
    */
    public ?bool $hasMembers = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoMembers 
    */
    public ?bool $hasNoMembers = null;
    
    /**
     * @var bool|null $hasNoSharedTaskViews 
    */
    public ?bool $hasNoSharedTaskViews = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasSharedTaskViews 
    */
    public ?bool $hasSharedTaskViews = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $memberId 
    */
    public ?string $memberId = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $permissionOverrides 
    */
    public ?string $permissionOverrides = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sharedTaskViewId 
    */
    public ?string $sharedTaskViewId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new StaffGroupsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasMembers 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoMembers 
     * @param bool|null $hasNoSharedTaskViews 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasSharedTaskViews 
     * @param bool|null $hasTasks 
     * @param int|null $limit 
     * @param string|null $memberId 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $permissionOverrides 
     * @param string|null $search 
     * @param string|null $sharedTaskViewId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $taskId 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $auditLogId = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasMembers = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoMembers = null, ?bool $hasNoSharedTaskViews = null, ?bool $hasNoTasks = null, ?bool $hasSharedTaskViews = null, ?bool $hasTasks = null, ?int $limit = null, ?string $memberId = null, ?string $name = null, ?int $page = null, ?string $permissionOverrides = null, ?string $search = null, ?string $sharedTaskViewId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $taskId = null, ?string $updatedAt = null) {
        $this->auditLogId = $auditLogId;
        $this->createdAt = $createdAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasMembers = $hasMembers;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoMembers = $hasNoMembers;
        $this->hasNoSharedTaskViews = $hasNoSharedTaskViews;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasSharedTaskViews = $hasSharedTaskViews;
        $this->hasTasks = $hasTasks;
        $this->limit = $limit;
        $this->memberId = $memberId;
        $this->name = $name;
        $this->page = $page;
        $this->permissionOverrides = $permissionOverrides;
        $this->search = $search;
        $this->sharedTaskViewId = $sharedTaskViewId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->taskId = $taskId;
        $this->updatedAt = $updatedAt;
    }

}
