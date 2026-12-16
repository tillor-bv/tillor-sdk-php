<?php

namespace Tillor\Generated\Orgs\Item\MeterCabinets;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists all meter cabinets with optional filtering and sorting.
*/
class MeterCabinetsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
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
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasMeters 
    */
    public ?bool $hasMeters = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoMeters 
    */
    public ?bool $hasNoMeters = null;
    
    /**
     * @var bool|null $hasNoTerrain 
    */
    public ?bool $hasNoTerrain = null;
    
    /**
     * @var bool|null $hasTerrain 
    */
    public ?bool $hasTerrain = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $meterId 
    */
    public ?string $meterId = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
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
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new MeterCabinetsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $auditLogId = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasMeters = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoMeters = null, ?bool $hasNoTerrain = null, ?bool $hasTerrain = null, ?int $limit = null, ?string $meterId = null, ?string $name = null, ?int $page = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $terrainId = null, ?string $updatedAt = null) {
        $this->auditLogId = $auditLogId;
        $this->createdAt = $createdAt;
        $this->description = $description;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasMeters = $hasMeters;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoMeters = $hasNoMeters;
        $this->hasNoTerrain = $hasNoTerrain;
        $this->hasTerrain = $hasTerrain;
        $this->limit = $limit;
        $this->meterId = $meterId;
        $this->name = $name;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->terrainId = $terrainId;
        $this->updatedAt = $updatedAt;
    }

}
