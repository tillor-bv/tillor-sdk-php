<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\NfcTags\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class NfcTagsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var NfcTagsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?NfcTagsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new NfcTagsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param NfcTagsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?NfcTagsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new NfcTagsItemRequestBuilderGetQueryParameters.
     * @param string|null $v 
     * @return NfcTagsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $v = null): NfcTagsItemRequestBuilderGetQueryParameters {
        return new NfcTagsItemRequestBuilderGetQueryParameters($v);
    }

}
