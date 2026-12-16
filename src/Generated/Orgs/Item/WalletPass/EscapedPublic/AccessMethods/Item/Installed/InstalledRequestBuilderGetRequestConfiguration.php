<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\Item\Installed;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class InstalledRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var InstalledRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?InstalledRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new InstalledRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param InstalledRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?InstalledRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new InstalledRequestBuilderGetQueryParameters.
     * @param string|null $v 
     * @return InstalledRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $v = null): InstalledRequestBuilderGetQueryParameters {
        return new InstalledRequestBuilderGetQueryParameters($v);
    }

}
