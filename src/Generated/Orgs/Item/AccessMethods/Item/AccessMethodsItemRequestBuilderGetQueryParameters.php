<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets an access method by its ID
*/
class AccessMethodsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new AccessMethodsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
