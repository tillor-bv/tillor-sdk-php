<?php

namespace Tillor\Generated\Orgs\Item\Organization\Memberships;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MembershipsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MembershipsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MembershipsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MembershipsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MembershipsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MembershipsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MembershipsRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param int|null $limit 
     * @param string|null $notificationPreferences 
     * @param string|null $organizationId 
     * @param int|null $page 
     * @param string|null $permissions 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $userId 
     * @return MembershipsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null, ?int $limit = null, ?string $notificationPreferences = null, ?string $organizationId = null, ?int $page = null, ?string $permissions = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $userId = null): MembershipsRequestBuilderGetQueryParameters {
        return new MembershipsRequestBuilderGetQueryParameters($escapedInclude, $limit, $notificationPreferences, $organizationId, $page, $permissions, $sortBy, $sortDir, $userId);
    }

}
