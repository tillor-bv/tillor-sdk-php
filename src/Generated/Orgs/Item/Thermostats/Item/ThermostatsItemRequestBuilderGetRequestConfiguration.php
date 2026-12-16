<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ThermostatsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ThermostatsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ThermostatsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ThermostatsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ThermostatsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ThermostatsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ThermostatsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return ThermostatsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): ThermostatsItemRequestBuilderGetQueryParameters {
        return new ThermostatsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
