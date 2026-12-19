<?php

namespace Tillor\Generated\Orgs\Item\Organization\Memberships;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Returns paginated organization memberships for the current organization. Supports filters, sorting, and optional includes. `user` gives the member's id, name and image, plus e-mail and phone for callers who may open the members settings (organization:memberships:write, organization:settings:read or :write, organization:integrations:read or :write). `organization` leaves out the VAT number, bank account and accountant addresses without organization:settings:read or :write.
*/
class MembershipsRequestBuilderGetQueryParameters 
{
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
     * @var string|null $notificationPreferences 
    */
    public ?string $notificationPreferences = null;
    
    /**
     * @var string|null $organizationId 
    */
    public ?string $organizationId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $permissions 
    */
    public ?string $permissions = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $userId 
    */
    public ?string $userId = null;
    
    /**
     * Instantiates a new MembershipsRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param int|null $limit 
     * @param string|null $notificationPreferences 
     * @param string|null $organizationId 
     * @param int|null $page 
     * @param string|null $permissions 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $userId 
    */
    public function __construct(?array $escapedInclude = null, ?int $limit = null, ?string $notificationPreferences = null, ?string $organizationId = null, ?int $page = null, ?string $permissions = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $userId = null) {
        $this->escapedInclude = $escapedInclude?? [];
        $this->limit = $limit;
        $this->notificationPreferences = $notificationPreferences;
        $this->organizationId = $organizationId;
        $this->page = $page;
        $this->permissions = $permissions;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->userId = $userId;
    }

}
