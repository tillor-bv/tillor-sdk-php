<?php

namespace Tillor\Generated\Orgs\Item\ControllerGroups;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists controller groups with pagination, filtering, and sorting.
*/
class ControllerGroupsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $authorizedNfcTagId 
    */
    public ?string $authorizedNfcTagId = null;
    
    /**
     * @var string|null $controllerId 
    */
    public ?string $controllerId = null;
    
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
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasAuthorizedNfcTags 
    */
    public ?bool $hasAuthorizedNfcTags = null;
    
    /**
     * @var bool|null $hasControllers 
    */
    public ?bool $hasControllers = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoAuthorizedNfcTags 
    */
    public ?bool $hasNoAuthorizedNfcTags = null;
    
    /**
     * @var bool|null $hasNoControllers 
    */
    public ?bool $hasNoControllers = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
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
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new ControllerGroupsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $auditLogId 
     * @param string|null $authorizedNfcTagId 
     * @param string|null $controllerId 
     * @param string|null $createdAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasAuthorizedNfcTags 
     * @param bool|null $hasControllers 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoAuthorizedNfcTags 
     * @param bool|null $hasNoControllers 
     * @param bool|null $hasNoEventLogs 
     * @param int|null $limit 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $auditLogId = null, ?string $authorizedNfcTagId = null, ?string $controllerId = null, ?string $createdAt = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasAuthorizedNfcTags = null, ?bool $hasControllers = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoAuthorizedNfcTags = null, ?bool $hasNoControllers = null, ?bool $hasNoEventLogs = null, ?int $limit = null, ?string $name = null, ?int $page = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $updatedAt = null) {
        $this->auditLogId = $auditLogId;
        $this->authorizedNfcTagId = $authorizedNfcTagId;
        $this->controllerId = $controllerId;
        $this->createdAt = $createdAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasAuthorizedNfcTags = $hasAuthorizedNfcTags;
        $this->hasControllers = $hasControllers;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoAuthorizedNfcTags = $hasNoAuthorizedNfcTags;
        $this->hasNoControllers = $hasNoControllers;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->limit = $limit;
        $this->name = $name;
        $this->page = $page;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->updatedAt = $updatedAt;
    }

}
