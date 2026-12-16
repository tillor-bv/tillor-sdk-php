<?php

namespace Tillor\Generated\Orgs\Item\TerrainTypes\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a terrain type by its ID.
*/
class TerrainTypesItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new TerrainTypesItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
