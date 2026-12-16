<?php

namespace Tillor\Generated\Orgs\Item\NfcTagTransactions\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class NfcTagTransactionsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var NfcTagTransactionsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?NfcTagTransactionsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new NfcTagTransactionsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param NfcTagTransactionsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?NfcTagTransactionsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new NfcTagTransactionsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return NfcTagTransactionsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): NfcTagTransactionsItemRequestBuilderGetQueryParameters {
        return new NfcTagTransactionsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
