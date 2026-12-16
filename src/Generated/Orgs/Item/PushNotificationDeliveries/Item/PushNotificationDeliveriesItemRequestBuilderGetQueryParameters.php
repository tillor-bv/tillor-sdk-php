<?php

namespace Tillor\Generated\Orgs\Item\PushNotificationDeliveries\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a push notification delivery by its ID. Use include for relations.
*/
class PushNotificationDeliveriesItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new PushNotificationDeliveriesItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
