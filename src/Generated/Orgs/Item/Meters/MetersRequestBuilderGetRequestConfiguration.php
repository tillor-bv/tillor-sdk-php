<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MetersRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MetersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MetersRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MetersRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MetersRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MetersRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MetersRequestBuilderGetQueryParameters.
     * @param string|null $alarmId 
     * @param string|null $anomalyId 
     * @param string|null $auditLogId 
     * @param string|null $commentId 
     * @param string|null $consumptionBatchId 
     * @param string|null $createdAt 
     * @param string|null $customFields 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasActiveAlarms 
     * @param bool|null $hasAlarms 
     * @param bool|null $hasAnomalies 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasComments 
     * @param bool|null $hasConsumptionBatches 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasLastReading 
     * @param bool|null $hasMeterCabinet 
     * @param bool|null $hasNoAlarms 
     * @param bool|null $hasNoAnomalies 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoComments 
     * @param bool|null $hasNoConsumptionBatches 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoLastReading 
     * @param bool|null $hasNoMeterCabinet 
     * @param bool|null $hasNoReadings 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasNoTerrain 
     * @param bool|null $hasReadings 
     * @param bool|null $hasTasks 
     * @param bool|null $hasTerrain 
     * @param string|null $lastReadingId 
     * @param int|null $limit 
     * @param string|null $manualMetadata 
     * @param string|null $meterCabinetId 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $provider 
     * @param string|null $readingId 
     * @param string|null $search 
     * @param string|null $serial 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param bool|null $switchOn 
     * @param string|null $taskId 
     * @param string|null $terrainId 
     * @param string|null $type 
     * @param string|null $updatedAt 
     * @return MetersRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $alarmId = null, ?string $anomalyId = null, ?string $auditLogId = null, ?string $commentId = null, ?string $consumptionBatchId = null, ?string $createdAt = null, ?string $customFields = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasActiveAlarms = null, ?bool $hasAlarms = null, ?bool $hasAnomalies = null, ?bool $hasAuditLogs = null, ?bool $hasComments = null, ?bool $hasConsumptionBatches = null, ?bool $hasEventLogs = null, ?bool $hasLastReading = null, ?bool $hasMeterCabinet = null, ?bool $hasNoAlarms = null, ?bool $hasNoAnomalies = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoComments = null, ?bool $hasNoConsumptionBatches = null, ?bool $hasNoEventLogs = null, ?bool $hasNoLastReading = null, ?bool $hasNoMeterCabinet = null, ?bool $hasNoReadings = null, ?bool $hasNoTasks = null, ?bool $hasNoTerrain = null, ?bool $hasReadings = null, ?bool $hasTasks = null, ?bool $hasTerrain = null, ?string $lastReadingId = null, ?int $limit = null, ?string $manualMetadata = null, ?string $meterCabinetId = null, ?string $name = null, ?int $page = null, ?string $provider = null, ?string $readingId = null, ?string $search = null, ?string $serial = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?bool $switchOn = null, ?string $taskId = null, ?string $terrainId = null, ?string $type = null, ?string $updatedAt = null): MetersRequestBuilderGetQueryParameters {
        return new MetersRequestBuilderGetQueryParameters($alarmId, $anomalyId, $auditLogId, $commentId, $consumptionBatchId, $createdAt, $customFields, $escapedInclude, $eventLogId, $hasActiveAlarms, $hasAlarms, $hasAnomalies, $hasAuditLogs, $hasComments, $hasConsumptionBatches, $hasEventLogs, $hasLastReading, $hasMeterCabinet, $hasNoAlarms, $hasNoAnomalies, $hasNoAuditLogs, $hasNoComments, $hasNoConsumptionBatches, $hasNoEventLogs, $hasNoLastReading, $hasNoMeterCabinet, $hasNoReadings, $hasNoTasks, $hasNoTerrain, $hasReadings, $hasTasks, $hasTerrain, $lastReadingId, $limit, $manualMetadata, $meterCabinetId, $name, $page, $provider, $readingId, $search, $serial, $sortBy, $sortDir, $switchOn, $taskId, $terrainId, $type, $updatedAt);
    }

}
