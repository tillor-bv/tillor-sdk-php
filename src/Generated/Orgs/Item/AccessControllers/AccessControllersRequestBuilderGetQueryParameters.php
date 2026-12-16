<?php

namespace Tillor\Generated\Orgs\Item\AccessControllers;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * List Access Controllers
*/
class AccessControllersRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $accessPointLinkId 
    */
    public ?string $accessPointLinkId = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $controllerType 
    */
    public ?string $controllerType = null;
    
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
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var bool|null $hasAccessPointLinks 
    */
    public ?bool $hasAccessPointLinks = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNoAccessPointLinks 
    */
    public ?bool $hasNoAccessPointLinks = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoOperations 
    */
    public ?bool $hasNoOperations = null;
    
    /**
     * @var bool|null $hasOperations 
    */
    public ?bool $hasOperations = null;
    
    /**
     * @var bool|null $isActive 
    */
    public ?bool $isActive = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var string|null $operationId 
    */
    public ?string $operationId = null;
    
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
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new AccessControllersRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $accessPointLinkId 
     * @param string|null $auditLogId 
     * @param string|null $controllerType 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAccessPointLinks 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAccessPointLinks 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoOperations 
     * @param bool|null $hasOperations 
     * @param bool|null $isActive 
     * @param int|null $limit 
     * @param string|null $name 
     * @param string|null $operationId 
     * @param int|null $page 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $accessPointLinkId = null, ?string $auditLogId = null, ?string $controllerType = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAccessPointLinks = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasNoAccessPointLinks = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoOperations = null, ?bool $hasOperations = null, ?bool $isActive = null, ?int $limit = null, ?string $name = null, ?string $operationId = null, ?int $page = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $updatedAt = null) {
        $this->accessPointLinkId = $accessPointLinkId;
        $this->auditLogId = $auditLogId;
        $this->controllerType = $controllerType;
        $this->createdAt = $createdAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAccessPointLinks = $hasAccessPointLinks;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAccessPointLinks = $hasNoAccessPointLinks;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoOperations = $hasNoOperations;
        $this->hasOperations = $hasOperations;
        $this->isActive = $isActive;
        $this->limit = $limit;
        $this->name = $name;
        $this->operationId = $operationId;
        $this->page = $page;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->updatedAt = $updatedAt;
    }

}
