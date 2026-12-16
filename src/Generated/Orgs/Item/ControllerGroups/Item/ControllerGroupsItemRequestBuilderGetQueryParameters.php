<?php

namespace Tillor\Generated\Orgs\Item\ControllerGroups\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets a controller group by its ID.
*/
class ControllerGroupsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new ControllerGroupsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
