<?php

namespace Tillor\Generated\Orgs\Item\TaskLabels;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TaskLabelsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TaskLabelsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TaskLabelsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TaskLabelsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TaskLabelsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TaskLabelsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TaskLabelsRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param string|null $color 
     * @param string|null $createdAt 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasTasks 
     * @param int|null $limit 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param float|null $targetDays 
     * @param string|null $taskId 
     * @param string|null $updatedAt 
     * @return TaskLabelsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $color = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoTasks = null, ?bool $hasTasks = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?float $targetDays = null, ?string $taskId = null, ?string $updatedAt = null): TaskLabelsRequestBuilderGetQueryParameters {
        return new TaskLabelsRequestBuilderGetQueryParameters($auditLogId, $color, $createdAt, $description, $escapedInclude, $eventLogId, $hasAuditLogs, $hasEventLogs, $hasNoAuditLogs, $hasNoEventLogs, $hasNoTasks, $hasTasks, $limit, $name, $page, $search, $sortBy, $sortDir, $targetDays, $taskId, $updatedAt);
    }

}
