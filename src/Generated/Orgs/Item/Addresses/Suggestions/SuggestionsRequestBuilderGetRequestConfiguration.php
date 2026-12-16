<?php

namespace Tillor\Generated\Orgs\Item\Addresses\Suggestions;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class SuggestionsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var SuggestionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?SuggestionsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new SuggestionsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param SuggestionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?SuggestionsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new SuggestionsRequestBuilderGetQueryParameters.
     * @param string|null $city 
     * @param string|null $countryCode 
     * @param int|null $limit 
     * @param GetModeQueryParameterType|null $mode 
     * @param string|null $query 
     * @param string|null $zipCode 
     * @return SuggestionsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $city = null, ?string $countryCode = null, ?int $limit = null, ?GetModeQueryParameterType $mode = null, ?string $query = null, ?string $zipCode = null): SuggestionsRequestBuilderGetQueryParameters {
        return new SuggestionsRequestBuilderGetQueryParameters($city, $countryCode, $limit, $mode, $query, $zipCode);
    }

}
