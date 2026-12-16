<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Shares;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class SharesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var SharesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?SharesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new SharesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param SharesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?SharesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new SharesRequestBuilderGetQueryParameters.
     * @param string|null $viewId 
     * @return SharesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $viewId = null): SharesRequestBuilderGetQueryParameters {
        return new SharesRequestBuilderGetQueryParameters($viewId);
    }

}
