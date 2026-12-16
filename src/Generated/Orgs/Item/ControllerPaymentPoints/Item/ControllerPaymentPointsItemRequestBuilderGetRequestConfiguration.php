<?php

namespace Tillor\Generated\Orgs\Item\ControllerPaymentPoints\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ControllerPaymentPointsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ControllerPaymentPointsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ControllerPaymentPointsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ControllerPaymentPointsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ControllerPaymentPointsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ControllerPaymentPointsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ControllerPaymentPointsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return ControllerPaymentPointsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): ControllerPaymentPointsItemRequestBuilderGetQueryParameters {
        return new ControllerPaymentPointsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
