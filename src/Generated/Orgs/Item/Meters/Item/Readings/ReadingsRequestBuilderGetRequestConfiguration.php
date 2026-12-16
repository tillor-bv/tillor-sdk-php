<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\Readings;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ReadingsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ReadingsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ReadingsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ReadingsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ReadingsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ReadingsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ReadingsRequestBuilderGetQueryParameters.
     * @param DateTime|null $end 
     * @param bool|null $includeClosestFallback 
     * @param bool|null $raw 
     * @param DateTime|null $start 
     * @param DateTime|null $targetDate 
     * @return ReadingsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?DateTime $end = null, ?bool $includeClosestFallback = null, ?bool $raw = null, ?DateTime $start = null, ?DateTime $targetDate = null): ReadingsRequestBuilderGetQueryParameters {
        return new ReadingsRequestBuilderGetQueryParameters($end, $includeClosestFallback, $raw, $start, $targetDate);
    }

}
