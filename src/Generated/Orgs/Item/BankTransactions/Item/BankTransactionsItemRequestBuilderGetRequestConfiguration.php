<?php

namespace Tillor\Generated\Orgs\Item\BankTransactions\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class BankTransactionsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var BankTransactionsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?BankTransactionsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new BankTransactionsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param BankTransactionsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?BankTransactionsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new BankTransactionsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return BankTransactionsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): BankTransactionsItemRequestBuilderGetQueryParameters {
        return new BankTransactionsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
