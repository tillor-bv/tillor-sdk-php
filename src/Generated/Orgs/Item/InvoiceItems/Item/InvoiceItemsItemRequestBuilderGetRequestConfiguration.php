<?php

namespace Tillor\Generated\Orgs\Item\InvoiceItems\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class InvoiceItemsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var InvoiceItemsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?InvoiceItemsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new InvoiceItemsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param InvoiceItemsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?InvoiceItemsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new InvoiceItemsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return InvoiceItemsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): InvoiceItemsItemRequestBuilderGetQueryParameters {
        return new InvoiceItemsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
