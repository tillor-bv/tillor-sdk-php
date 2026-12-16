<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets an invoice by its ID with optional includes. Use include parameter to include relations like items, customer.
*/
class ItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new ItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
