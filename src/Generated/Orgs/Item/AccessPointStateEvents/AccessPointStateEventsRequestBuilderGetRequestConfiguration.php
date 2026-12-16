<?php

namespace Tillor\Generated\Orgs\Item\AccessPointStateEvents;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AccessPointStateEventsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AccessPointStateEventsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AccessPointStateEventsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AccessPointStateEventsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AccessPointStateEventsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AccessPointStateEventsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AccessPointStateEventsRequestBuilderGetQueryParameters.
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
     * @return AccessPointStateEventsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessPointId = null, ?string $createdAt = null, ?array $escapedInclude = null, ?int $limit = null, ?string $metadata = null, ?int $page = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $state = null): AccessPointStateEventsRequestBuilderGetQueryParameters {
        return new AccessPointStateEventsRequestBuilderGetQueryParameters($accessPointId, $createdAt, $escapedInclude, $limit, $metadata, $page, $sortBy, $sortDir, $source, $state);
    }

}
