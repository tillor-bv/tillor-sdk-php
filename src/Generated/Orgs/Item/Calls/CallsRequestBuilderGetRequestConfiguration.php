<?php

namespace Tillor\Generated\Orgs\Item\Calls;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CallsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CallsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CallsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CallsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CallsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CallsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CallsRequestBuilderGetQueryParameters.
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
     * @return CallsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $contactId = null, ?string $createdAt = null, ?string $currentTranscriptionId = null, ?string $customerId = null, ?string $direction = null, ?float $duration = null, ?array $escapedInclude = null, ?string $externalId = null, ?string $from = null, ?bool $hasContact = null, ?bool $hasCurrentTranscription = null, ?bool $hasCustomer = null, ?bool $hasLogs = null, ?bool $hasNoContact = null, ?bool $hasNoCurrentTranscription = null, ?bool $hasNoCustomer = null, ?bool $hasNoLogs = null, ?bool $hasNoTasks = null, ?bool $hasNoTranscriptions = null, ?bool $hasTasks = null, ?bool $hasTranscriptions = null, ?int $limit = null, ?string $logId = null, ?string $maybeCallerName = null, ?int $page = null, ?string $phoneNumber = null, ?string $recordingStatus = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $state = null, ?string $taskId = null, ?string $to = null, ?string $transcriptionId = null, ?string $updatedAt = null): CallsRequestBuilderGetQueryParameters {
        return new CallsRequestBuilderGetQueryParameters($contactId, $createdAt, $currentTranscriptionId, $customerId, $direction, $duration, $escapedInclude, $externalId, $from, $hasContact, $hasCurrentTranscription, $hasCustomer, $hasLogs, $hasNoContact, $hasNoCurrentTranscription, $hasNoCustomer, $hasNoLogs, $hasNoTasks, $hasNoTranscriptions, $hasTasks, $hasTranscriptions, $limit, $logId, $maybeCallerName, $page, $phoneNumber, $recordingStatus, $search, $sortBy, $sortDir, $state, $taskId, $to, $transcriptionId, $updatedAt);
    }

}
