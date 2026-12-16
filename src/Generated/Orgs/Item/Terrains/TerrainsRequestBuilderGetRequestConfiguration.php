<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TerrainsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TerrainsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TerrainsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TerrainsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TerrainsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TerrainsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TerrainsRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param bool|null $bookable 
     * @param string|null $calculatedTariff 
     * @param string|null $commentId 
     * @param string|null $createdAt 
     * @param string|null $customFields 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $geoJson 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasComments 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasMeterCabinets 
     * @param bool|null $hasMeters 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoComments 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoMeterCabinets 
     * @param bool|null $hasNoMeters 
     * @param bool|null $hasNoOccupations 
     * @param bool|null $hasNoReservations 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasNoTerrainType 
     * @param bool|null $hasNoThermostats 
     * @param bool|null $hasOccupations 
     * @param bool|null $hasReservations 
     * @param bool|null $hasTasks 
     * @param bool|null $hasTerrainType 
     * @param bool|null $hasThermostats 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $meterCabinetId 
     * @param string|null $meterId 
     * @param string|null $name 
     * @param string|null $occupationId 
     * @param int|null $page 
     * @param string|null $reservationId 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param float|null $surfaceArea 
     * @param string|null $taskId 
     * @param string|null $terrainTypeId 
     * @param string|null $thermostatId 
     * @param string|null $updatedAt 
     * @return TerrainsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?bool $bookable = null, ?string $calculatedTariff = null, ?string $commentId = null, ?string $createdAt = null, ?string $customFields = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $geoJson = null, ?bool $hasAuditLogs = null, ?bool $hasComments = null, ?bool $hasEventLogs = null, ?bool $hasMeterCabinets = null, ?bool $hasMeters = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoComments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoMeterCabinets = null, ?bool $hasNoMeters = null, ?bool $hasNoOccupations = null, ?bool $hasNoReservations = null, ?bool $hasNoTasks = null, ?bool $hasNoTerrainType = null, ?bool $hasNoThermostats = null, ?bool $hasOccupations = null, ?bool $hasReservations = null, ?bool $hasTasks = null, ?bool $hasTerrainType = null, ?bool $hasThermostats = null, ?int $limit = null, ?string $metadata = null, ?string $meterCabinetId = null, ?string $meterId = null, ?string $name = null, ?string $occupationId = null, ?int $page = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?float $surfaceArea = null, ?string $taskId = null, ?string $terrainTypeId = null, ?string $thermostatId = null, ?string $updatedAt = null): TerrainsRequestBuilderGetQueryParameters {
        return new TerrainsRequestBuilderGetQueryParameters($auditLogId, $bookable, $calculatedTariff, $commentId, $createdAt, $customFields, $description, $escapedInclude, $eventLogId, $geoJson, $hasAuditLogs, $hasComments, $hasEventLogs, $hasMeterCabinets, $hasMeters, $hasNoAuditLogs, $hasNoComments, $hasNoEventLogs, $hasNoMeterCabinets, $hasNoMeters, $hasNoOccupations, $hasNoReservations, $hasNoTasks, $hasNoTerrainType, $hasNoThermostats, $hasOccupations, $hasReservations, $hasTasks, $hasTerrainType, $hasThermostats, $limit, $metadata, $meterCabinetId, $meterId, $name, $occupationId, $page, $reservationId, $search, $sortBy, $sortDir, $surfaceArea, $taskId, $terrainTypeId, $thermostatId, $updatedAt);
    }

}
