<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AccessLogsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AccessLogsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AccessLogsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AccessLogsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AccessLogsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AccessLogsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AccessLogsRequestBuilderGetQueryParameters.
     * @param string|null $accessMethodId 
     * @param string|null $accessMethodStatus 
     * @param string|null $accessMethodType 
     * @param string|null $accessPointId 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $externalUuid 
     * @param bool|null $hasAccessMethod 
     * @param bool|null $hasAccessPoint 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasMatchedByEntries 
     * @param bool|null $hasMatchedLprEntry 
     * @param bool|null $hasNoAccessMethod 
     * @param bool|null $hasNoAccessPoint 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoMatchedByEntries 
     * @param bool|null $hasNoMatchedLprEntry 
     * @param int|null $limit 
     * @param string|null $matchedByEntryId 
     * @param string|null $matchedLprEntryId 
     * @param string|null $metadata 
     * @param int|null $page 
     * @param string|null $search 
     * @param string|null $secondReading 
     * @param string|null $secondReadingAt 
     * @param string|null $secondReadingOutcome 
     * @param string|null $secondReadingPlate 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $updatedAt 
     * @param string|null $value 
     * @return AccessLogsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessMethodId = null, ?string $accessMethodStatus = null, ?string $accessMethodType = null, ?string $accessPointId = null, ?string $createdAt = null, ?string $customerId = null, ?array $escapedInclude = null, ?string $externalUuid = null, ?bool $hasAccessMethod = null, ?bool $hasAccessPoint = null, ?bool $hasCustomer = null, ?bool $hasMatchedByEntries = null, ?bool $hasMatchedLprEntry = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoAccessPoint = null, ?bool $hasNoCustomer = null, ?bool $hasNoMatchedByEntries = null, ?bool $hasNoMatchedLprEntry = null, ?int $limit = null, ?string $matchedByEntryId = null, ?string $matchedLprEntryId = null, ?string $metadata = null, ?int $page = null, ?string $search = null, ?string $secondReading = null, ?string $secondReadingAt = null, ?string $secondReadingOutcome = null, ?string $secondReadingPlate = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null, ?string $value = null): AccessLogsRequestBuilderGetQueryParameters {
        return new AccessLogsRequestBuilderGetQueryParameters($accessMethodId, $accessMethodStatus, $accessMethodType, $accessPointId, $createdAt, $customerId, $escapedInclude, $externalUuid, $hasAccessMethod, $hasAccessPoint, $hasCustomer, $hasMatchedByEntries, $hasMatchedLprEntry, $hasNoAccessMethod, $hasNoAccessPoint, $hasNoCustomer, $hasNoMatchedByEntries, $hasNoMatchedLprEntry, $limit, $matchedByEntryId, $matchedLprEntryId, $metadata, $page, $search, $secondReading, $secondReadingAt, $secondReadingOutcome, $secondReadingPlate, $sortBy, $sortDir, $status, $updatedAt, $value);
    }

}
