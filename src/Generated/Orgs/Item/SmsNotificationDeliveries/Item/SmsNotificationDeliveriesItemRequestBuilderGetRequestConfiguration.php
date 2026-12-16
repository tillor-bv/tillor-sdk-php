<?php

namespace Tillor\Generated\Orgs\Item\SmsNotificationDeliveries\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class SmsNotificationDeliveriesItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new SmsNotificationDeliveriesItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters {
        return new SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
