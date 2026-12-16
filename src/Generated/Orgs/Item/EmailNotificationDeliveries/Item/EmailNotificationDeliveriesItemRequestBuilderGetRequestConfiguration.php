<?php

namespace Tillor\Generated\Orgs\Item\EmailNotificationDeliveries\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class EmailNotificationDeliveriesItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new EmailNotificationDeliveriesItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters {
        return new EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
