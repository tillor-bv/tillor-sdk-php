<?php

namespace Tillor\Generated\Orgs\Item\AccessOperations;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * List Access Method Operations
*/
class AccessOperationsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessControllerId 
    */
    public ?string $accessControllerId = null;
    
    /**
     * @var string|null $accessMethodId 
    */
    public ?string $accessMethodId = null;
    
    /**
     * @var string|null $action 
    */
    public ?string $action = null;
    
    /**
     * @var string|null $claimedAt 
    */
    public ?string $claimedAt = null;
    
    /**
     * @var string|null $commands 
    */
    public ?string $commands = null;
    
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
     * @var string|null $executedAt 
    */
    public ?string $executedAt = null;
    
    /**
     * @var bool|null $hasAccessController 
    */
    public ?bool $hasAccessController = null;
    
    /**
     * @var bool|null $hasAccessMethod 
    */
    public ?bool $hasAccessMethod = null;
    
    /**
     * @var bool|null $hasNoAccessController 
    */
    public ?bool $hasNoAccessController = null;
    
    /**
     * @var bool|null $hasNoAccessMethod 
    */
    public ?bool $hasNoAccessMethod = null;
    
    /**
     * @var bool|null $hasNoTargetCustomer 
    */
    public ?bool $hasNoTargetCustomer = null;
    
    /**
     * @var bool|null $hasNoTriggeredBy 
    */
    public ?bool $hasNoTriggeredBy = null;
    
    /**
     * @var bool|null $hasTargetCustomer 
    */
    public ?bool $hasTargetCustomer = null;
    
    /**
     * @var bool|null $hasTriggeredBy 
    */
    public ?bool $hasTriggeredBy = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $responses 
    */
    public ?string $responses = null;
    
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
     * @var string|null $targetAccessMethodType 
    */
    public ?string $targetAccessMethodType = null;
    
    /**
     * @var string|null $targetAccessMethodValue 
    */
    public ?string $targetAccessMethodValue = null;
    
    /**
     * @var string|null $targetCustomerId 
    */
    public ?string $targetCustomerId = null;
    
    /**
     * @var string|null $targetPeriodFrom 
    */
    public ?string $targetPeriodFrom = null;
    
    /**
     * @var string|null $targetPeriodTo 
    */
    public ?string $targetPeriodTo = null;
    
    /**
     * @var string|null $triggeredById 
    */
    public ?string $triggeredById = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new AccessOperationsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accessControllerId 
     * @param string|null $accessMethodId 
     * @param string|null $action 
     * @param string|null $claimedAt 
     * @param string|null $commands 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $executedAt 
     * @param bool|null $hasAccessController 
     * @param bool|null $hasAccessMethod 
     * @param bool|null $hasNoAccessController 
     * @param bool|null $hasNoAccessMethod 
     * @param bool|null $hasNoTargetCustomer 
     * @param bool|null $hasNoTriggeredBy 
     * @param bool|null $hasTargetCustomer 
     * @param bool|null $hasTriggeredBy 
     * @param int|null $limit 
     * @param int|null $page 
     * @param string|null $responses 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $targetAccessMethodType 
     * @param string|null $targetAccessMethodValue 
     * @param string|null $targetCustomerId 
     * @param string|null $targetPeriodFrom 
     * @param string|null $targetPeriodTo 
     * @param string|null $triggeredById 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $accessControllerId = null, ?string $accessMethodId = null, ?string $action = null, ?string $claimedAt = null, ?string $commands = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $executedAt = null, ?bool $hasAccessController = null, ?bool $hasAccessMethod = null, ?bool $hasNoAccessController = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoTargetCustomer = null, ?bool $hasNoTriggeredBy = null, ?bool $hasTargetCustomer = null, ?bool $hasTriggeredBy = null, ?int $limit = null, ?int $page = null, ?string $responses = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $targetAccessMethodType = null, ?string $targetAccessMethodValue = null, ?string $targetCustomerId = null, ?string $targetPeriodFrom = null, ?string $targetPeriodTo = null, ?string $triggeredById = null, ?string $updatedAt = null) {
        $this->accessControllerId = $accessControllerId;
        $this->accessMethodId = $accessMethodId;
        $this->action = $action;
        $this->claimedAt = $claimedAt;
        $this->commands = $commands;
        $this->createdAt = $createdAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->executedAt = $executedAt;
        $this->hasAccessController = $hasAccessController;
        $this->hasAccessMethod = $hasAccessMethod;
        $this->hasNoAccessController = $hasNoAccessController;
        $this->hasNoAccessMethod = $hasNoAccessMethod;
        $this->hasNoTargetCustomer = $hasNoTargetCustomer;
        $this->hasNoTriggeredBy = $hasNoTriggeredBy;
        $this->hasTargetCustomer = $hasTargetCustomer;
        $this->hasTriggeredBy = $hasTriggeredBy;
        $this->limit = $limit;
        $this->page = $page;
        $this->responses = $responses;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->status = $status;
        $this->targetAccessMethodType = $targetAccessMethodType;
        $this->targetAccessMethodValue = $targetAccessMethodValue;
        $this->targetCustomerId = $targetCustomerId;
        $this->targetPeriodFrom = $targetPeriodFrom;
        $this->targetPeriodTo = $targetPeriodTo;
        $this->triggeredById = $triggeredById;
        $this->updatedAt = $updatedAt;
    }

}
