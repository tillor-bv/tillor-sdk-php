<?php

namespace Tillor\Generated\Orgs\Item\AccessOperations\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AccessOperationsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AccessOperationsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AccessOperationsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AccessOperationsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AccessOperationsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AccessOperationsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AccessOperationsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return AccessOperationsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): AccessOperationsItemRequestBuilderGetQueryParameters {
        return new AccessOperationsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
