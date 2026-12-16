<?php

namespace Tillor\Generated\Orgs\Item\IntegrationAlarms;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists alarms raised by integrated systems, on a meter or on an ICY controller, with pagination, filtering, and sorting. Filter by meter, controller, resolution state, dates, and message. Optional search matches message, external ID, or meter name. Include `meter` or `icyController` for the device the alarm is on; exactly one of `meterId` and `icyControllerId` is set.
*/
class IntegrationAlarmsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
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
     * @var bool|null $hasIcyController 
    */
    public ?bool $hasIcyController = null;
    
    /**
     * @var bool|null $hasMeter 
    */
    public ?bool $hasMeter = null;
    
    /**
     * @var bool|null $hasNoIcyController 
    */
    public ?bool $hasNoIcyController = null;
    
    /**
     * @var bool|null $hasNoMeter 
    */
    public ?bool $hasNoMeter = null;
    
    /**
     * @var string|null $icyControllerId 
    */
    public ?string $icyControllerId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $message 
    */
    public ?string $message = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $meterId 
    */
    public ?string $meterId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $resolvedAt 
    */
    public ?string $resolvedAt = null;
    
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
     * @var string|null $startedAt 
    */
    public ?string $startedAt = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new IntegrationAlarmsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $externalId 
     * @param bool|null $hasIcyController 
     * @param bool|null $hasMeter 
     * @param bool|null $hasNoIcyController 
     * @param bool|null $hasNoMeter 
     * @param string|null $icyControllerId 
     * @param int|null $limit 
     * @param string|null $message 
     * @param string|null $metadata 
     * @param string|null $meterId 
     * @param int|null $page 
     * @param string|null $resolvedAt 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $startedAt 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $createdAt = null, ?array $escapedInclude = null, ?string $externalId = null, ?bool $hasIcyController = null, ?bool $hasMeter = null, ?bool $hasNoIcyController = null, ?bool $hasNoMeter = null, ?string $icyControllerId = null, ?int $limit = null, ?string $message = null, ?string $metadata = null, ?string $meterId = null, ?int $page = null, ?string $resolvedAt = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $startedAt = null, ?string $updatedAt = null) {
        $this->createdAt = $createdAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->externalId = $externalId;
        $this->hasIcyController = $hasIcyController;
        $this->hasMeter = $hasMeter;
        $this->hasNoIcyController = $hasNoIcyController;
        $this->hasNoMeter = $hasNoMeter;
        $this->icyControllerId = $icyControllerId;
        $this->limit = $limit;
        $this->message = $message;
        $this->metadata = $metadata;
        $this->meterId = $meterId;
        $this->page = $page;
        $this->resolvedAt = $resolvedAt;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->startedAt = $startedAt;
        $this->updatedAt = $updatedAt;
    }

}
