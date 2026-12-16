<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists terrains with pagination, filtering, sorting, and includes. Supports virtual fields: customer and occupation. Supports direct relations: meters, occupations, reservations, comments.
*/
class TerrainsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var bool|null $bookable 
    */
    public ?bool $bookable = null;
    
    /**
     * @var string|null $calculatedTariff 
    */
    public ?string $calculatedTariff = null;
    
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customFields 
    */
    public ?string $customFields = null;
    
    /**
     * @var string|null $description 
    */
    public ?string $description = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var string|null $geoJson 
    */
    public ?string $geoJson = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasComments 
    */
    public ?bool $hasComments = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasMeterCabinets 
    */
    public ?bool $hasMeterCabinets = null;
    
    /**
     * @var bool|null $hasMeters 
    */
    public ?bool $hasMeters = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoComments 
    */
    public ?bool $hasNoComments = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoMeterCabinets 
    */
    public ?bool $hasNoMeterCabinets = null;
    
    /**
     * @var bool|null $hasNoMeters 
    */
    public ?bool $hasNoMeters = null;
    
    /**
     * @var bool|null $hasNoOccupations 
    */
    public ?bool $hasNoOccupations = null;
    
    /**
     * @var bool|null $hasNoReservations 
    */
    public ?bool $hasNoReservations = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasNoTerrainType 
    */
    public ?bool $hasNoTerrainType = null;
    
    /**
     * @var bool|null $hasNoThermostats 
    */
    public ?bool $hasNoThermostats = null;
    
    /**
     * @var bool|null $hasOccupations 
    */
    public ?bool $hasOccupations = null;
    
    /**
     * @var bool|null $hasReservations 
    */
    public ?bool $hasReservations = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var bool|null $hasTerrainType 
    */
    public ?bool $hasTerrainType = null;
    
    /**
     * @var bool|null $hasThermostats 
    */
    public ?bool $hasThermostats = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $meterCabinetId 
    */
    public ?string $meterCabinetId = null;
    
    /**
     * @var string|null $meterId 
    */
    public ?string $meterId = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var string|null $occupationId 
    */
    public ?string $occupationId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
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
     * @var float|null $surfaceArea 
    */
    public ?float $surfaceArea = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $terrainTypeId 
    */
    public ?string $terrainTypeId = null;
    
    /**
     * @var string|null $thermostatId 
    */
    public ?string $thermostatId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new TerrainsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $auditLogId = null, ?bool $bookable = null, ?string $calculatedTariff = null, ?string $commentId = null, ?string $createdAt = null, ?string $customFields = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $geoJson = null, ?bool $hasAuditLogs = null, ?bool $hasComments = null, ?bool $hasEventLogs = null, ?bool $hasMeterCabinets = null, ?bool $hasMeters = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoComments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoMeterCabinets = null, ?bool $hasNoMeters = null, ?bool $hasNoOccupations = null, ?bool $hasNoReservations = null, ?bool $hasNoTasks = null, ?bool $hasNoTerrainType = null, ?bool $hasNoThermostats = null, ?bool $hasOccupations = null, ?bool $hasReservations = null, ?bool $hasTasks = null, ?bool $hasTerrainType = null, ?bool $hasThermostats = null, ?int $limit = null, ?string $metadata = null, ?string $meterCabinetId = null, ?string $meterId = null, ?string $name = null, ?string $occupationId = null, ?int $page = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?float $surfaceArea = null, ?string $taskId = null, ?string $terrainTypeId = null, ?string $thermostatId = null, ?string $updatedAt = null) {
        $this->auditLogId = $auditLogId;
        $this->bookable = $bookable;
        $this->calculatedTariff = $calculatedTariff;
        $this->commentId = $commentId;
        $this->createdAt = $createdAt;
        $this->customFields = $customFields;
        $this->description = $description;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->geoJson = $geoJson;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasComments = $hasComments;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasMeterCabinets = $hasMeterCabinets;
        $this->hasMeters = $hasMeters;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoComments = $hasNoComments;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoMeterCabinets = $hasNoMeterCabinets;
        $this->hasNoMeters = $hasNoMeters;
        $this->hasNoOccupations = $hasNoOccupations;
        $this->hasNoReservations = $hasNoReservations;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasNoTerrainType = $hasNoTerrainType;
        $this->hasNoThermostats = $hasNoThermostats;
        $this->hasOccupations = $hasOccupations;
        $this->hasReservations = $hasReservations;
        $this->hasTasks = $hasTasks;
        $this->hasTerrainType = $hasTerrainType;
        $this->hasThermostats = $hasThermostats;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->meterCabinetId = $meterCabinetId;
        $this->meterId = $meterId;
        $this->name = $name;
        $this->occupationId = $occupationId;
        $this->page = $page;
        $this->reservationId = $reservationId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->surfaceArea = $surfaceArea;
        $this->taskId = $taskId;
        $this->terrainTypeId = $terrainTypeId;
        $this->thermostatId = $thermostatId;
        $this->updatedAt = $updatedAt;
    }

}
