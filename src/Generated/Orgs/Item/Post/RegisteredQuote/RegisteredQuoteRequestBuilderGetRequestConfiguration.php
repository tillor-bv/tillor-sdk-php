<?php

namespace Tillor\Generated\Orgs\Item\Post\RegisteredQuote;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class RegisteredQuoteRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var RegisteredQuoteRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?RegisteredQuoteRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new RegisteredQuoteRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param RegisteredQuoteRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?RegisteredQuoteRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new RegisteredQuoteRequestBuilderGetQueryParameters.
     * @param string|null $country 
     * @param string|null $zipCode 
     * @return RegisteredQuoteRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $country = null, ?string $zipCode = null): RegisteredQuoteRequestBuilderGetQueryParameters {
        return new RegisteredQuoteRequestBuilderGetQueryParameters($country, $zipCode);
    }

}
