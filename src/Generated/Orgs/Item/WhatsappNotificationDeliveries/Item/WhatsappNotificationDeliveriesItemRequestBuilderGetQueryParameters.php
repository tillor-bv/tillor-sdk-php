<?php

namespace Tillor\Generated\Orgs\Item\WhatsappNotificationDeliveries\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a WhatsApp notification delivery by its ID. Use include for relations.
*/
class WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new WhatsappNotificationDeliveriesItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
