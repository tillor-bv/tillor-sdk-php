<?php

namespace Tillor\Generated\Orgs\Item\TaskViews;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists the task views visible to the current user: every organization view plus their own personal views.
*/
class TaskViewsRequestBuilderGetQueryParameters 
{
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
     * @var string|null $definition 
    */
    public ?string $definition = null;
    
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
     * @var string|null $followId 
    */
    public ?string $followId = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasFollows 
    */
    public ?bool $hasFollows = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoFollows 
    */
    public ?bool $hasNoFollows = null;
    
    /**
     * @var bool|null $hasNoOwner 
    */
    public ?bool $hasNoOwner = null;
    
    /**
     * @var bool|null $hasNoSharedWith 
    */
    public ?bool $hasNoSharedWith = null;
    
    /**
     * @var bool|null $hasNoSharedWithGroups 
    */
    public ?bool $hasNoSharedWithGroups = null;
    
    /**
     * @var bool|null $hasNoShares 
    */
    public ?bool $hasNoShares = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasNoUserStates 
    */
    public ?bool $hasNoUserStates = null;
    
    /**
     * @var bool|null $hasOwner 
    */
    public ?bool $hasOwner = null;
    
    /**
     * @var bool|null $hasSharedWith 
    */
    public ?bool $hasSharedWith = null;
    
    /**
     * @var bool|null $hasSharedWithGroups 
    */
    public ?bool $hasSharedWithGroups = null;
    
    /**
     * @var bool|null $hasShares 
    */
    public ?bool $hasShares = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var bool|null $hasUserStates 
    */
    public ?bool $hasUserStates = null;
    
    /**
     * @var string|null $icon 
    */
    public ?string $icon = null;
    
    /**
     * @var string|null $kind 
    */
    public ?string $kind = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var string|null $ownerId 
    */
    public ?string $ownerId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $scope 
    */
    public ?string $scope = null;
    
    /**
     * @var string|null $sharedWithGroupId 
    */
    public ?string $sharedWithGroupId = null;
    
    /**
     * @var string|null $sharedWithId 
    */
    public ?string $sharedWithId = null;
    
    /**
     * @var string|null $shareId 
    */
    public ?string $shareId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var float|null $sortOrder 
    */
    public ?float $sortOrder = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $userStateId 
    */
    public ?string $userStateId = null;
    
    /**
     * Instantiates a new TaskViewsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $color 
     * @param string|null $createdAt 
     * @param string|null $definition 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $followId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasFollows 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoFollows 
     * @param bool|null $hasNoOwner 
     * @param bool|null $hasNoSharedWith 
     * @param bool|null $hasNoSharedWithGroups 
     * @param bool|null $hasNoShares 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasNoUserStates 
     * @param bool|null $hasOwner 
     * @param bool|null $hasSharedWith 
     * @param bool|null $hasSharedWithGroups 
     * @param bool|null $hasShares 
     * @param bool|null $hasTasks 
     * @param bool|null $hasUserStates 
     * @param string|null $icon 
     * @param string|null $kind 
     * @param int|null $limit 
     * @param string|null $name 
     * @param string|null $ownerId 
     * @param int|null $page 
     * @param string|null $scope 
     * @param string|null $sharedWithGroupId 
     * @param string|null $sharedWithId 
     * @param string|null $shareId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param float|null $sortOrder 
     * @param string|null $taskId 
     * @param string|null $updatedAt 
     * @param string|null $userStateId 
    */
    public function __construct(?string $auditLogId = null, ?string $color = null, ?string $createdAt = null, ?string $definition = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $followId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasFollows = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoFollows = null, ?bool $hasNoOwner = null, ?bool $hasNoSharedWith = null, ?bool $hasNoSharedWithGroups = null, ?bool $hasNoShares = null, ?bool $hasNoTasks = null, ?bool $hasNoUserStates = null, ?bool $hasOwner = null, ?bool $hasSharedWith = null, ?bool $hasSharedWithGroups = null, ?bool $hasShares = null, ?bool $hasTasks = null, ?bool $hasUserStates = null, ?string $icon = null, ?string $kind = null, ?int $limit = null, ?string $name = null, ?string $ownerId = null, ?int $page = null, ?string $scope = null, ?string $sharedWithGroupId = null, ?string $sharedWithId = null, ?string $shareId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?float $sortOrder = null, ?string $taskId = null, ?string $updatedAt = null, ?string $userStateId = null) {
        $this->auditLogId = $auditLogId;
        $this->color = $color;
        $this->createdAt = $createdAt;
        $this->definition = $definition;
        $this->description = $description;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->followId = $followId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasFollows = $hasFollows;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoFollows = $hasNoFollows;
        $this->hasNoOwner = $hasNoOwner;
        $this->hasNoSharedWith = $hasNoSharedWith;
        $this->hasNoSharedWithGroups = $hasNoSharedWithGroups;
        $this->hasNoShares = $hasNoShares;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasNoUserStates = $hasNoUserStates;
        $this->hasOwner = $hasOwner;
        $this->hasSharedWith = $hasSharedWith;
        $this->hasSharedWithGroups = $hasSharedWithGroups;
        $this->hasShares = $hasShares;
        $this->hasTasks = $hasTasks;
        $this->hasUserStates = $hasUserStates;
        $this->icon = $icon;
        $this->kind = $kind;
        $this->limit = $limit;
        $this->name = $name;
        $this->ownerId = $ownerId;
        $this->page = $page;
        $this->scope = $scope;
        $this->sharedWithGroupId = $sharedWithGroupId;
        $this->sharedWithId = $sharedWithId;
        $this->shareId = $shareId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->sortOrder = $sortOrder;
        $this->taskId = $taskId;
        $this->updatedAt = $updatedAt;
        $this->userStateId = $userStateId;
    }

}
