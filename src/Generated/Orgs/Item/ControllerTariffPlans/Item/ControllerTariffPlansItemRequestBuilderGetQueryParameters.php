<?php

namespace Tillor\Generated\Orgs\Item\ControllerTariffPlans\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets a controller tariff plan by its ID.
*/
class ControllerTariffPlansItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new ControllerTariffPlansItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
