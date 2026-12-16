<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\ConsumptionTrends;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ConsumptionTrendsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ConsumptionTrendsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ConsumptionTrendsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ConsumptionTrendsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ConsumptionTrendsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ConsumptionTrendsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ConsumptionTrendsRequestBuilderGetQueryParameters.
     * @param DateTime|null $end 
     * @param GetGranularityQueryParameterType|null $granularity 
     * @param DateTime|null $start 
     * @return ConsumptionTrendsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $end = null, ?GetGranularityQueryParameterType $granularity = null, ?DateTime $start = null): ConsumptionTrendsRequestBuilderGetQueryParameters {
        return new ConsumptionTrendsRequestBuilderGetQueryParameters($end, $granularity, $start);
    }

}
