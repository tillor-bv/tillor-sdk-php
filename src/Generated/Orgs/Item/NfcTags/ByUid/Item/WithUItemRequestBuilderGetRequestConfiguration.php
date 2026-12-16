<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\ByUid\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WithUItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WithUItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WithUItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WithUItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WithUItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WithUItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WithUItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return WithUItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): WithUItemRequestBuilderGetQueryParameters {
        return new WithUItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
