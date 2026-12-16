<?php

namespace Tillor\Generated\Orgs\Item\Calls;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists VOIP calls with filtering, sorting, and pagination
*/
class CallsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $contactId 
    */
    public ?string $contactId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $currentTranscriptionId 
    */
    public ?string $currentTranscriptionId = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $direction 
    */
    public ?string $direction = null;
    
    /**
     * @var float|null $duration 
    */
    public ?float $duration = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $externalId 
    */
    public ?string $externalId = null;
    
    /**
     * @var string|null $from 
    */
    public ?string $from = null;
    
    /**
     * @var bool|null $hasContact 
    */
    public ?bool $hasContact = null;
    
    /**
     * @var bool|null $hasCurrentTranscription 
    */
    public ?bool $hasCurrentTranscription = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasLogs 
    */
    public ?bool $hasLogs = null;
    
    /**
     * @var bool|null $hasNoContact 
    */
    public ?bool $hasNoContact = null;
    
    /**
     * @var bool|null $hasNoCurrentTranscription 
    */
    public ?bool $hasNoCurrentTranscription = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoLogs 
    */
    public ?bool $hasNoLogs = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasNoTranscriptions 
    */
    public ?bool $hasNoTranscriptions = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var bool|null $hasTranscriptions 
    */
    public ?bool $hasTranscriptions = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $logId 
    */
    public ?string $logId = null;
    
    /**
     * @var string|null $maybeCallerName 
    */
    public ?string $maybeCallerName = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $phoneNumber 
    */
    public ?string $phoneNumber = null;
    
    /**
     * @var string|null $recordingStatus 
    */
    public ?string $recordingStatus = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $state 
    */
    public ?string $state = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $to 
    */
    public ?string $to = null;
    
    /**
     * @var string|null $transcriptionId 
    */
    public ?string $transcriptionId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new CallsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $contactId 
     * @param string|null $createdAt 
     * @param string|null $currentTranscriptionId 
     * @param string|null $customerId 
     * @param string|null $direction 
     * @param float|null $duration 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $externalId 
     * @param string|null $from 
     * @param bool|null $hasContact 
     * @param bool|null $hasCurrentTranscription 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasLogs 
     * @param bool|null $hasNoContact 
     * @param bool|null $hasNoCurrentTranscription 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoLogs 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasNoTranscriptions 
     * @param bool|null $hasTasks 
     * @param bool|null $hasTranscriptions 
     * @param int|null $limit 
     * @param string|null $logId 
     * @param string|null $maybeCallerName 
     * @param int|null $page 
     * @param string|null $phoneNumber 
     * @param string|null $recordingStatus 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $state 
     * @param string|null $taskId 
     * @param string|null $to 
     * @param string|null $transcriptionId 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $contactId = null, ?string $createdAt = null, ?string $currentTranscriptionId = null, ?string $customerId = null, ?string $direction = null, ?float $duration = null, ?array $escapedInclude = null, ?string $externalId = null, ?string $from = null, ?bool $hasContact = null, ?bool $hasCurrentTranscription = null, ?bool $hasCustomer = null, ?bool $hasLogs = null, ?bool $hasNoContact = null, ?bool $hasNoCurrentTranscription = null, ?bool $hasNoCustomer = null, ?bool $hasNoLogs = null, ?bool $hasNoTasks = null, ?bool $hasNoTranscriptions = null, ?bool $hasTasks = null, ?bool $hasTranscriptions = null, ?int $limit = null, ?string $logId = null, ?string $maybeCallerName = null, ?int $page = null, ?string $phoneNumber = null, ?string $recordingStatus = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $state = null, ?string $taskId = null, ?string $to = null, ?string $transcriptionId = null, ?string $updatedAt = null) {
        $this->contactId = $contactId;
        $this->createdAt = $createdAt;
        $this->currentTranscriptionId = $currentTranscriptionId;
        $this->customerId = $customerId;
        $this->direction = $direction;
        $this->duration = $duration;
        $this->escapedInclude = $escapedInclude?? [];
        $this->externalId = $externalId;
        $this->from = $from;
        $this->hasContact = $hasContact;
        $this->hasCurrentTranscription = $hasCurrentTranscription;
        $this->hasCustomer = $hasCustomer;
        $this->hasLogs = $hasLogs;
        $this->hasNoContact = $hasNoContact;
        $this->hasNoCurrentTranscription = $hasNoCurrentTranscription;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoLogs = $hasNoLogs;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasNoTranscriptions = $hasNoTranscriptions;
        $this->hasTasks = $hasTasks;
        $this->hasTranscriptions = $hasTranscriptions;
        $this->limit = $limit;
        $this->logId = $logId;
        $this->maybeCallerName = $maybeCallerName;
        $this->page = $page;
        $this->phoneNumber = $phoneNumber;
        $this->recordingStatus = $recordingStatus;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->state = $state;
        $this->taskId = $taskId;
        $this->to = $to;
        $this->transcriptionId = $transcriptionId;
        $this->updatedAt = $updatedAt;
    }

}
