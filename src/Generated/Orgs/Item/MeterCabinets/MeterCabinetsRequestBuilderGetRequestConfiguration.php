<?php

namespace Tillor\Generated\Orgs\Item\MeterCabinets;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MeterCabinetsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MeterCabinetsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MeterCabinetsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MeterCabinetsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MeterCabinetsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MeterCabinetsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MeterCabinetsRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param string|null $createdAt 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasMeters 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoMeters 
     * @param bool|null $hasNoTerrain 
     * @param bool|null $hasTerrain 
     * @param int|null $limit 
     * @param string|null $meterId 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $terrainId 
     * @param string|null $updatedAt 
     * @return MeterCabinetsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasMeters = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoMeters = null, ?bool $hasNoTerrain = null, ?bool $hasTerrain = null, ?int $limit = null, ?string $meterId = null, ?string $name = null, ?int $page = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $terrainId = null, ?string $updatedAt = null): MeterCabinetsRequestBuilderGetQueryParameters {
        return new MeterCabinetsRequestBuilderGetQueryParameters($auditLogId, $createdAt, $description, $escapedInclude, $eventLogId, $hasAuditLogs, $hasEventLogs, $hasMeters, $hasNoAuditLogs, $hasNoEventLogs, $hasNoMeters, $hasNoTerrain, $hasTerrain, $limit, $meterId, $name, $page, $search, $sortBy, $sortDir, $terrainId, $updatedAt);
    }

}
