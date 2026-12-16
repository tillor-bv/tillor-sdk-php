<?php

namespace Tillor\Generated\Orgs\Item\IntegrationAlarms\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class IntegrationAlarmsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var IntegrationAlarmsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?IntegrationAlarmsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new IntegrationAlarmsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param IntegrationAlarmsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?IntegrationAlarmsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new IntegrationAlarmsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return IntegrationAlarmsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): IntegrationAlarmsItemRequestBuilderGetQueryParameters {
        return new IntegrationAlarmsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
