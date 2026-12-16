<?php

namespace Tillor\Generated\Orgs\Item\VehiclePresences;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists per-plate vehicle presence derived from LPR reads at barriers (inside, ghost, or left), with filtering, sorting, and pagination
*/
class VehiclePresencesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessMethodId 
    */
    public ?string $accessMethodId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $enteredAt 
    */
    public ?string $enteredAt = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $ghostedAt 
    */
    public ?string $ghostedAt = null;
    
    /**
     * @var bool|null $hasAccessMethod 
    */
    public ?bool $hasAccessMethod = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasLastAccessPoint 
    */
    public ?bool $hasLastAccessPoint = null;
    
    /**
     * @var bool|null $hasNoAccessMethod 
    */
    public ?bool $hasNoAccessMethod = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoLastAccessPoint 
    */
    public ?bool $hasNoLastAccessPoint = null;
    
    /**
     * @var string|null $lastAccessPointId 
    */
    public ?string $lastAccessPointId = null;
    
    /**
     * @var string|null $lastSeenAt 
    */
    public ?string $lastSeenAt = null;
    
    /**
     * @var string|null $leftAt 
    */
    public ?string $leftAt = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $plate 
    */
    public ?string $plate = null;
    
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
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new VehiclePresencesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accessMethodId 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $enteredAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $ghostedAt 
     * @param bool|null $hasAccessMethod 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasLastAccessPoint 
     * @param bool|null $hasNoAccessMethod 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoLastAccessPoint 
     * @param string|null $lastAccessPointId 
     * @param string|null $lastSeenAt 
     * @param string|null $leftAt 
     * @param int|null $limit 
     * @param int|null $page 
     * @param string|null $plate 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $accessMethodId = null, ?string $createdAt = null, ?string $customerId = null, ?string $enteredAt = null, ?array $escapedInclude = null, ?string $ghostedAt = null, ?bool $hasAccessMethod = null, ?bool $hasCustomer = null, ?bool $hasLastAccessPoint = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoCustomer = null, ?bool $hasNoLastAccessPoint = null, ?string $lastAccessPointId = null, ?string $lastSeenAt = null, ?string $leftAt = null, ?int $limit = null, ?int $page = null, ?string $plate = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null) {
        $this->accessMethodId = $accessMethodId;
        $this->createdAt = $createdAt;
        $this->customerId = $customerId;
        $this->enteredAt = $enteredAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->ghostedAt = $ghostedAt;
        $this->hasAccessMethod = $hasAccessMethod;
        $this->hasCustomer = $hasCustomer;
        $this->hasLastAccessPoint = $hasLastAccessPoint;
        $this->hasNoAccessMethod = $hasNoAccessMethod;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoLastAccessPoint = $hasNoLastAccessPoint;
        $this->lastAccessPointId = $lastAccessPointId;
        $this->lastSeenAt = $lastSeenAt;
        $this->leftAt = $leftAt;
        $this->limit = $limit;
        $this->page = $page;
        $this->plate = $plate;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->updatedAt = $updatedAt;
    }

}
