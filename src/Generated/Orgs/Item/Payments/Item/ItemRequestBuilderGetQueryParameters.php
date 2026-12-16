<?php

namespace Tillor\Generated\Orgs\Item\Payments\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Returns a single payment by ID with optional relation includes (e.g. customer, invoice).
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
