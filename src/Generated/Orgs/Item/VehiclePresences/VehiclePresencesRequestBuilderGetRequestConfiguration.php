<?php

namespace Tillor\Generated\Orgs\Item\VehiclePresences;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class VehiclePresencesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var VehiclePresencesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?VehiclePresencesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new VehiclePresencesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param VehiclePresencesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?VehiclePresencesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new VehiclePresencesRequestBuilderGetQueryParameters.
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
     * @return VehiclePresencesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessMethodId = null, ?string $createdAt = null, ?string $customerId = null, ?string $enteredAt = null, ?array $escapedInclude = null, ?string $ghostedAt = null, ?bool $hasAccessMethod = null, ?bool $hasCustomer = null, ?bool $hasLastAccessPoint = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoCustomer = null, ?bool $hasNoLastAccessPoint = null, ?string $lastAccessPointId = null, ?string $lastSeenAt = null, ?string $leftAt = null, ?int $limit = null, ?int $page = null, ?string $plate = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null): VehiclePresencesRequestBuilderGetQueryParameters {
        return new VehiclePresencesRequestBuilderGetQueryParameters($accessMethodId, $createdAt, $customerId, $enteredAt, $escapedInclude, $ghostedAt, $hasAccessMethod, $hasCustomer, $hasLastAccessPoint, $hasNoAccessMethod, $hasNoCustomer, $hasNoLastAccessPoint, $lastAccessPointId, $lastSeenAt, $leftAt, $limit, $page, $plate, $search, $sortBy, $sortDir, $status, $updatedAt);
    }

}
