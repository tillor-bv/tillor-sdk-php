<?php

namespace Tillor\Generated\Orgs\Item\Notifications\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a notification delivery by its ID. Use include for relations.
*/
class NotificationsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new NotificationsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
