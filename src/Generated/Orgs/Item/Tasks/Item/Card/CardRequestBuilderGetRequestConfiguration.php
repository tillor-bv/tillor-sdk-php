<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Card;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CardRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CardRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CardRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CardRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CardRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CardRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CardRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return CardRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): CardRequestBuilderGetQueryParameters {
        return new CardRequestBuilderGetQueryParameters($escapedInclude);
    }

}
