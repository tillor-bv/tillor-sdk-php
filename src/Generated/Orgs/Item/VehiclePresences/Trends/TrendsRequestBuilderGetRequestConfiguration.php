<?php

namespace Tillor\Generated\Orgs\Item\VehiclePresences\Trends;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TrendsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TrendsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TrendsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TrendsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TrendsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TrendsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TrendsRequestBuilderGetQueryParameters.
     * @param DateTime|null $end 
     * @param DateTime|null $start 
     * @return TrendsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $end = null, ?DateTime $start = null): TrendsRequestBuilderGetQueryParameters {
        return new TrendsRequestBuilderGetQueryParameters($end, $start);
    }

}
