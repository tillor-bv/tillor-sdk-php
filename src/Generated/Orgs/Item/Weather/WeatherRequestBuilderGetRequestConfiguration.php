<?php

namespace Tillor\Generated\Orgs\Item\Weather;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WeatherRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WeatherRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WeatherRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WeatherRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WeatherRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WeatherRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WeatherRequestBuilderGetQueryParameters.
     * @param string|null $from 
     * @param string|null $to 
     * @return WeatherRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $from = null, ?string $to = null): WeatherRequestBuilderGetQueryParameters {
        return new WeatherRequestBuilderGetQueryParameters($from, $to);
    }

}
