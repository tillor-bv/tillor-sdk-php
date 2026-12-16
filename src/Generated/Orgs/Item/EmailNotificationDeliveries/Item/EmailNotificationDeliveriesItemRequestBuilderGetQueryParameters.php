<?php

namespace Tillor\Generated\Orgs\Item\EmailNotificationDeliveries\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves an email notification delivery by its ID. Use include for relations.
*/
class EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new EmailNotificationDeliveriesItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
