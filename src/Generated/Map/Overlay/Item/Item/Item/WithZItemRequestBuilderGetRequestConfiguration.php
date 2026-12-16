<?php

namespace Tillor\Generated\Map\Overlay\Item\Item\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WithZItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WithZItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WithZItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WithZItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WithZItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WithZItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WithZItemRequestBuilderGetQueryParameters.
     * @param string|null $orgId 
     * @param string|null $style 
     * @return WithZItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $orgId = null, ?string $style = null): WithZItemRequestBuilderGetQueryParameters {
        return new WithZItemRequestBuilderGetQueryParameters($orgId, $style);
    }

}
