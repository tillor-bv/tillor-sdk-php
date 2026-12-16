<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices\ExtendOccupationCreditSources;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ExtendOccupationCreditSourcesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ExtendOccupationCreditSourcesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters.
     * @param string|null $excludeInvoiceId 
     * @param string|null $terrainId 
     * @return ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $excludeInvoiceId = null, ?string $terrainId = null): ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters {
        return new ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters($excludeInvoiceId, $terrainId);
    }

}
