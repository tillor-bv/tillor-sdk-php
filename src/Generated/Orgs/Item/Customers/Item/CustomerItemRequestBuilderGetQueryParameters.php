<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a customer by their ID. Supports virtual fields: terrains, meters, consumption (same as list endpoint).
*/
class CustomerItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new CustomerItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
