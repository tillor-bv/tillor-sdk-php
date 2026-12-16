<?php

namespace Tillor\Generated\Orgs\Item\IntegrationAlarms\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets an alarm by ID. Use include to load the meter or the ICY controller the alarm is on.
*/
class IntegrationAlarmsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new IntegrationAlarmsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
