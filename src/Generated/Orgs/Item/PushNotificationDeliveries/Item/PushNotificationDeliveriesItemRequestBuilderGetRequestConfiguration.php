<?php

namespace Tillor\Generated\Orgs\Item\PushNotificationDeliveries\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PushNotificationDeliveriesItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PushNotificationDeliveriesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PushNotificationDeliveriesItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PushNotificationDeliveriesItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PushNotificationDeliveriesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PushNotificationDeliveriesItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PushNotificationDeliveriesItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return PushNotificationDeliveriesItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): PushNotificationDeliveriesItemRequestBuilderGetQueryParameters {
        return new PushNotificationDeliveriesItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
