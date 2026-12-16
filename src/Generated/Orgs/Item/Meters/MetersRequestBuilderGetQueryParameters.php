<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists meters with pagination, filtering, and sorting. Supports filtering by type, provider, terrain, and search. Can include relations like terrain (with nested occupations and customer), lastReading, alarms, and metadata. Use 'customer' or 'occupation' in include to fetch nested data through terrain.
*/
class MetersRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $alarmId 
    */
    public ?string $alarmId = null;
    
    /**
     * @var string|null $anomalyId 
    */
    public ?string $anomalyId = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var string|null $consumptionBatchId 
    */
    public ?string $consumptionBatchId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customFields 
    */
    public ?string $customFields = null;
    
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
     * @var bool|null $hasActiveAlarms 
    */
    public ?bool $hasActiveAlarms = null;
    
    /**
     * @var bool|null $hasAlarms 
    */
    public ?bool $hasAlarms = null;
    
    /**
     * @var bool|null $hasAnomalies 
    */
    public ?bool $hasAnomalies = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasComments 
    */
    public ?bool $hasComments = null;
    
    /**
     * @var bool|null $hasConsumptionBatches 
    */
    public ?bool $hasConsumptionBatches = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasLastReading 
    */
    public ?bool $hasLastReading = null;
    
    /**
     * @var bool|null $hasMeterCabinet 
    */
    public ?bool $hasMeterCabinet = null;
    
    /**
     * @var bool|null $hasNoAlarms 
    */
    public ?bool $hasNoAlarms = null;
    
    /**
     * @var bool|null $hasNoAnomalies 
    */
    public ?bool $hasNoAnomalies = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoComments 
    */
    public ?bool $hasNoComments = null;
    
    /**
     * @var bool|null $hasNoConsumptionBatches 
    */
    public ?bool $hasNoConsumptionBatches = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoLastReading 
    */
    public ?bool $hasNoLastReading = null;
    
    /**
     * @var bool|null $hasNoMeterCabinet 
    */
    public ?bool $hasNoMeterCabinet = null;
    
    /**
     * @var bool|null $hasNoReadings 
    */
    public ?bool $hasNoReadings = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasNoTerrain 
    */
    public ?bool $hasNoTerrain = null;
    
    /**
     * @var bool|null $hasReadings 
    */
    public ?bool $hasReadings = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var bool|null $hasTerrain 
    */
    public ?bool $hasTerrain = null;
    
    /**
     * @var string|null $lastReadingId 
    */
    public ?string $lastReadingId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $manualMetadata 
    */
    public ?string $manualMetadata = null;
    
    /**
     * @var string|null $meterCabinetId 
    */
    public ?string $meterCabinetId = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $provider 
    */
    public ?string $provider = null;
    
    /**
     * @var string|null $readingId 
    */
    public ?string $readingId = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $serial 
    */
    public ?string $serial = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var bool|null $switchOn 
    */
    public ?bool $switchOn = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * @var string|null $type 
    */
    public ?string $type = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new MetersRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $alarmId = null, ?string $anomalyId = null, ?string $auditLogId = null, ?string $commentId = null, ?string $consumptionBatchId = null, ?string $createdAt = null, ?string $customFields = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasActiveAlarms = null, ?bool $hasAlarms = null, ?bool $hasAnomalies = null, ?bool $hasAuditLogs = null, ?bool $hasComments = null, ?bool $hasConsumptionBatches = null, ?bool $hasEventLogs = null, ?bool $hasLastReading = null, ?bool $hasMeterCabinet = null, ?bool $hasNoAlarms = null, ?bool $hasNoAnomalies = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoComments = null, ?bool $hasNoConsumptionBatches = null, ?bool $hasNoEventLogs = null, ?bool $hasNoLastReading = null, ?bool $hasNoMeterCabinet = null, ?bool $hasNoReadings = null, ?bool $hasNoTasks = null, ?bool $hasNoTerrain = null, ?bool $hasReadings = null, ?bool $hasTasks = null, ?bool $hasTerrain = null, ?string $lastReadingId = null, ?int $limit = null, ?string $manualMetadata = null, ?string $meterCabinetId = null, ?string $name = null, ?int $page = null, ?string $provider = null, ?string $readingId = null, ?string $search = null, ?string $serial = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?bool $switchOn = null, ?string $taskId = null, ?string $terrainId = null, ?string $type = null, ?string $updatedAt = null) {
        $this->alarmId = $alarmId;
        $this->anomalyId = $anomalyId;
        $this->auditLogId = $auditLogId;
        $this->commentId = $commentId;
        $this->consumptionBatchId = $consumptionBatchId;
        $this->createdAt = $createdAt;
        $this->customFields = $customFields;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasActiveAlarms = $hasActiveAlarms;
        $this->hasAlarms = $hasAlarms;
        $this->hasAnomalies = $hasAnomalies;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasComments = $hasComments;
        $this->hasConsumptionBatches = $hasConsumptionBatches;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasLastReading = $hasLastReading;
        $this->hasMeterCabinet = $hasMeterCabinet;
        $this->hasNoAlarms = $hasNoAlarms;
        $this->hasNoAnomalies = $hasNoAnomalies;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoComments = $hasNoComments;
        $this->hasNoConsumptionBatches = $hasNoConsumptionBatches;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoLastReading = $hasNoLastReading;
        $this->hasNoMeterCabinet = $hasNoMeterCabinet;
        $this->hasNoReadings = $hasNoReadings;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasNoTerrain = $hasNoTerrain;
        $this->hasReadings = $hasReadings;
        $this->hasTasks = $hasTasks;
        $this->hasTerrain = $hasTerrain;
        $this->lastReadingId = $lastReadingId;
        $this->limit = $limit;
        $this->manualMetadata = $manualMetadata;
        $this->meterCabinetId = $meterCabinetId;
        $this->name = $name;
        $this->page = $page;
        $this->provider = $provider;
        $this->readingId = $readingId;
        $this->search = $search;
        $this->serial = $serial;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->switchOn = $switchOn;
        $this->taskId = $taskId;
        $this->terrainId = $terrainId;
        $this->type = $type;
        $this->updatedAt = $updatedAt;
    }

}
