<?php

namespace Tillor\Generated\Orgs\Item\AutomationRuns;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AutomationRunsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AutomationRunsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AutomationRunsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AutomationRunsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AutomationRunsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AutomationRunsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AutomationRunsRequestBuilderGetQueryParameters.
     * @param string|null $automationId 
     * @param string|null $error 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventKey 
     * @param string|null $finishedAt 
     * @param string|null $idempotencyKey 
     * @param int|null $limit 
     * @param float|null $loopIndex 
     * @param string|null $nextNodeId 
     * @param int|null $page 
     * @param string|null $parentRunId 
     * @param string|null $resumeAt 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $startedAt 
     * @param string|null $status 
     * @param string|null $subjectId 
     * @param string|null $traceId 
     * @param string|null $triggerRunId 
     * @param string|null $updatedAt 
     * @param string|null $waitEventKeys 
     * @param string|null $waitSubjectId 
     * @param string|null $wakeUpRunId 
     * @return AutomationRunsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $automationId = null, ?string $error = null, ?array $escapedInclude = null, ?string $eventKey = null, ?string $finishedAt = null, ?string $idempotencyKey = null, ?int $limit = null, ?float $loopIndex = null, ?string $nextNodeId = null, ?int $page = null, ?string $parentRunId = null, ?string $resumeAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $startedAt = null, ?string $status = null, ?string $subjectId = null, ?string $traceId = null, ?string $triggerRunId = null, ?string $updatedAt = null, ?string $waitEventKeys = null, ?string $waitSubjectId = null, ?string $wakeUpRunId = null): AutomationRunsRequestBuilderGetQueryParameters {
        return new AutomationRunsRequestBuilderGetQueryParameters($automationId, $error, $escapedInclude, $eventKey, $finishedAt, $idempotencyKey, $limit, $loopIndex, $nextNodeId, $page, $parentRunId, $resumeAt, $sortBy, $sortDir, $startedAt, $status, $subjectId, $traceId, $triggerRunId, $updatedAt, $waitEventKeys, $waitSubjectId, $wakeUpRunId);
    }

}
