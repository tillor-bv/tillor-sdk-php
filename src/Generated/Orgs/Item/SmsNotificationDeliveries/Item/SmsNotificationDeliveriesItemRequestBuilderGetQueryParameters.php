<?php

namespace Tillor\Generated\Orgs\Item\SmsNotificationDeliveries\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves an SMS notification delivery by its ID. Use include for relations.
*/
class SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new SmsNotificationDeliveriesItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
