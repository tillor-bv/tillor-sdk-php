<?php

namespace Tillor\Generated\Orgs\Item\StaffGroups;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class StaffGroupsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var StaffGroupsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?StaffGroupsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new StaffGroupsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param StaffGroupsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?StaffGroupsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new StaffGroupsRequestBuilderGetQueryParameters.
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
     * @return StaffGroupsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasMembers = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoMembers = null, ?bool $hasNoSharedTaskViews = null, ?bool $hasNoTasks = null, ?bool $hasSharedTaskViews = null, ?bool $hasTasks = null, ?int $limit = null, ?string $memberId = null, ?string $name = null, ?int $page = null, ?string $permissionOverrides = null, ?string $search = null, ?string $sharedTaskViewId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $taskId = null, ?string $updatedAt = null): StaffGroupsRequestBuilderGetQueryParameters {
        return new StaffGroupsRequestBuilderGetQueryParameters($auditLogId, $createdAt, $escapedInclude, $eventLogId, $hasAuditLogs, $hasEventLogs, $hasMembers, $hasNoAuditLogs, $hasNoEventLogs, $hasNoMembers, $hasNoSharedTaskViews, $hasNoTasks, $hasSharedTaskViews, $hasTasks, $limit, $memberId, $name, $page, $permissionOverrides, $search, $sharedTaskViewId, $sortBy, $sortDir, $taskId, $updatedAt);
    }

}
