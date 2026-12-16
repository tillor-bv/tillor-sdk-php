<?php

namespace Tillor\Generated\Orgs\Item\Payments\Unassigned;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class UnassignedRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var UnassignedRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?UnassignedRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new UnassignedRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param UnassignedRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?UnassignedRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new UnassignedRequestBuilderGetQueryParameters.
     * @param string|null $customerId 
     * @param float|null $limit 
     * @return UnassignedRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $customerId = null, ?float $limit = null): UnassignedRequestBuilderGetQueryParameters {
        return new UnassignedRequestBuilderGetQueryParameters($customerId, $limit);
    }

}
