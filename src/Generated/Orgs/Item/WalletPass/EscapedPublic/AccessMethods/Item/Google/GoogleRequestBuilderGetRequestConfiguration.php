<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\Item\Google;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class GoogleRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var GoogleRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?GoogleRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new GoogleRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param GoogleRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?GoogleRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new GoogleRequestBuilderGetQueryParameters.
     * @param string|null $v 
     * @return GoogleRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $v = null): GoogleRequestBuilderGetQueryParameters {
        return new GoogleRequestBuilderGetQueryParameters($v);
    }

}
