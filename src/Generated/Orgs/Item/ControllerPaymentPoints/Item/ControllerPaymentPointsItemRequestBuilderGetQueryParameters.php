<?php

namespace Tillor\Generated\Orgs\Item\ControllerPaymentPoints\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets a controller payment point by its ID.
*/
class ControllerPaymentPointsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new ControllerPaymentPointsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
