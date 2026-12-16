<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CustomerItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CustomerItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CustomerItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CustomerItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CustomerItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CustomerItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CustomerItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return CustomerItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): CustomerItemRequestBuilderGetQueryParameters {
        return new CustomerItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
