<?php

namespace Tillor\Generated\Orgs\Item\Thermostats\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a thermostat by its ID, with its latest reported state and the unconfirmed desired values in `pendingSettings`.
*/
class ThermostatsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new ThermostatsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
