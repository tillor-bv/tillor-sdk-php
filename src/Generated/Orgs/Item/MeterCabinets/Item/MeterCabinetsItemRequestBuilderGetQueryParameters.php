<?php

namespace Tillor\Generated\Orgs\Item\MeterCabinets\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a meter cabinet by its ID.
*/
class MeterCabinetsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new MeterCabinetsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
