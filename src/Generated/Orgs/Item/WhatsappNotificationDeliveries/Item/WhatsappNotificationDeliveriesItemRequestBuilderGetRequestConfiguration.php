<?php

namespace Tillor\Generated\Orgs\Item\WhatsappNotificationDeliveries\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WhatsappNotificationDeliveriesItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WhatsappNotificationDeliveriesItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters {
        return new WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
