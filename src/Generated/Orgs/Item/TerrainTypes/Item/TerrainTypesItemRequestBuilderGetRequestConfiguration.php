<?php

namespace Tillor\Generated\Orgs\Item\TerrainTypes\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TerrainTypesItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TerrainTypesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TerrainTypesItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TerrainTypesItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TerrainTypesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TerrainTypesItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TerrainTypesItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return TerrainTypesItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): TerrainTypesItemRequestBuilderGetQueryParameters {
        return new TerrainTypesItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
