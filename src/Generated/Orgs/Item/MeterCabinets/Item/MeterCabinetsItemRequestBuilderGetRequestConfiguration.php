<?php

namespace Tillor\Generated\Orgs\Item\MeterCabinets\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MeterCabinetsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MeterCabinetsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MeterCabinetsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MeterCabinetsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MeterCabinetsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MeterCabinetsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MeterCabinetsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return MeterCabinetsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): MeterCabinetsItemRequestBuilderGetQueryParameters {
        return new MeterCabinetsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
