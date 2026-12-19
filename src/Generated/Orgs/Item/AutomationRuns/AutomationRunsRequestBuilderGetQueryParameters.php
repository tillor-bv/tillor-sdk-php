<?php

namespace Tillor\Generated\Orgs\Item\AutomationRuns;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists automation runs with what each step did; filter by automationId. With automations:write the runs carry the data each step read and wrote (HTTP responses, filled-in values); with only automations:read they show which steps ran and how, with that data replaced by ••••.
*/
class AutomationRunsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $automationId 
    */
    public ?string $automationId = null;
    
    /**
     * @var string|null $error 
    */
    public ?string $error = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventKey 
    */
    public ?string $eventKey = null;
    
    /**
     * @var string|null $finishedAt 
    */
    public ?string $finishedAt = null;
    
    /**
     * @var string|null $idempotencyKey 
    */
    public ?string $idempotencyKey = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var float|null $loopIndex 
    */
    public ?float $loopIndex = null;
    
    /**
     * @var string|null $nextNodeId 
    */
    public ?string $nextNodeId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $parentRunId 
    */
    public ?string $parentRunId = null;
    
    /**
     * @var string|null $resumeAt 
    */
    public ?string $resumeAt = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $startedAt 
    */
    public ?string $startedAt = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $subjectId 
    */
    public ?string $subjectId = null;
    
    /**
     * @var string|null $traceId 
    */
    public ?string $traceId = null;
    
    /**
     * @var string|null $triggerRunId 
    */
    public ?string $triggerRunId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $waitEventKeys 
    */
    public ?string $waitEventKeys = null;
    
    /**
     * @var string|null $waitSubjectId 
    */
    public ?string $waitSubjectId = null;
    
    /**
     * @var string|null $wakeUpRunId 
    */
    public ?string $wakeUpRunId = null;
    
    /**
     * Instantiates a new AutomationRunsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $automationId = null, ?string $error = null, ?array $escapedInclude = null, ?string $eventKey = null, ?string $finishedAt = null, ?string $idempotencyKey = null, ?int $limit = null, ?float $loopIndex = null, ?string $nextNodeId = null, ?int $page = null, ?string $parentRunId = null, ?string $resumeAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $startedAt = null, ?string $status = null, ?string $subjectId = null, ?string $traceId = null, ?string $triggerRunId = null, ?string $updatedAt = null, ?string $waitEventKeys = null, ?string $waitSubjectId = null, ?string $wakeUpRunId = null) {
        $this->automationId = $automationId;
        $this->error = $error;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventKey = $eventKey;
        $this->finishedAt = $finishedAt;
        $this->idempotencyKey = $idempotencyKey;
        $this->limit = $limit;
        $this->loopIndex = $loopIndex;
        $this->nextNodeId = $nextNodeId;
        $this->page = $page;
        $this->parentRunId = $parentRunId;
        $this->resumeAt = $resumeAt;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->startedAt = $startedAt;
        $this->status = $status;
        $this->subjectId = $subjectId;
        $this->traceId = $traceId;
        $this->triggerRunId = $triggerRunId;
        $this->updatedAt = $updatedAt;
        $this->waitEventKeys = $waitEventKeys;
        $this->waitSubjectId = $waitSubjectId;
        $this->wakeUpRunId = $wakeUpRunId;
    }

}
