<?php

namespace Tillor\Generated\Orgs\Item\TaskViews;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TaskViewsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TaskViewsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TaskViewsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TaskViewsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TaskViewsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TaskViewsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TaskViewsRequestBuilderGetQueryParameters.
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
     * @return TaskViewsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $color = null, ?string $createdAt = null, ?string $definition = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $followId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasFollows = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoFollows = null, ?bool $hasNoOwner = null, ?bool $hasNoSharedWith = null, ?bool $hasNoSharedWithGroups = null, ?bool $hasNoShares = null, ?bool $hasNoTasks = null, ?bool $hasNoUserStates = null, ?bool $hasOwner = null, ?bool $hasSharedWith = null, ?bool $hasSharedWithGroups = null, ?bool $hasShares = null, ?bool $hasTasks = null, ?bool $hasUserStates = null, ?string $icon = null, ?string $kind = null, ?int $limit = null, ?string $name = null, ?string $ownerId = null, ?int $page = null, ?string $scope = null, ?string $sharedWithGroupId = null, ?string $sharedWithId = null, ?string $shareId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?float $sortOrder = null, ?string $taskId = null, ?string $updatedAt = null, ?string $userStateId = null): TaskViewsRequestBuilderGetQueryParameters {
        return new TaskViewsRequestBuilderGetQueryParameters($auditLogId, $color, $createdAt, $definition, $description, $escapedInclude, $eventLogId, $followId, $hasAuditLogs, $hasEventLogs, $hasFollows, $hasNoAuditLogs, $hasNoEventLogs, $hasNoFollows, $hasNoOwner, $hasNoSharedWith, $hasNoSharedWithGroups, $hasNoShares, $hasNoTasks, $hasNoUserStates, $hasOwner, $hasSharedWith, $hasSharedWithGroups, $hasShares, $hasTasks, $hasUserStates, $icon, $kind, $limit, $name, $ownerId, $page, $scope, $sharedWithGroupId, $sharedWithId, $shareId, $sortBy, $sortDir, $sortOrder, $taskId, $updatedAt, $userStateId);
    }

}
