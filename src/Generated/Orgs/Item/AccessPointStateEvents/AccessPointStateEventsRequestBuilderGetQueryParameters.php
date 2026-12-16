<?php

namespace Tillor\Generated\Orgs\Item\AccessPointStateEvents;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists physical open/closed history for access points (e.g. Shelly i4 contact sensors), with filtering, sorting, and pagination
*/
class AccessPointStateEventsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessPointId 
    */
    public ?string $accessPointId = null;
    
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
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $source 
    */
    public ?string $source = null;
    
    /**
     * @var string|null $state 
    */
    public ?string $state = null;
    
    /**
     * Instantiates a new AccessPointStateEventsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accessPointId 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param int|null $page 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $source 
     * @param string|null $state 
    */
    public function __construct(?string $accessPointId = null, ?string $createdAt = null, ?array $escapedInclude = null, ?int $limit = null, ?string $metadata = null, ?int $page = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $state = null) {
        $this->accessPointId = $accessPointId;
        $this->createdAt = $createdAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->page = $page;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->source = $source;
        $this->state = $state;
    }

}
