<?php

namespace Tillor\Generated\Orgs\Item\ControllerTariffPlans\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ControllerTariffPlansItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ControllerTariffPlansItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ControllerTariffPlansItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ControllerTariffPlansItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ControllerTariffPlansItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ControllerTariffPlansItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ControllerTariffPlansItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return ControllerTariffPlansItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): ControllerTariffPlansItemRequestBuilderGetQueryParameters {
        return new ControllerTariffPlansItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
