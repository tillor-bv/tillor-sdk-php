<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AccessMethodsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AccessMethodsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AccessMethodsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AccessMethodsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AccessMethodsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AccessMethodsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AccessMethodsItemRequestBuilderGetQueryParameters.
     * @param string|null $v 
     * @return AccessMethodsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $v = null): AccessMethodsItemRequestBuilderGetQueryParameters {
        return new AccessMethodsItemRequestBuilderGetQueryParameters($v);
    }

}
