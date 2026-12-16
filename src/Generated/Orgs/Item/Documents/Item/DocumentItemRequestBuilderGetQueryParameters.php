<?php

namespace Tillor\Generated\Orgs\Item\Documents\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a document by its ID.
*/
class DocumentItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new DocumentItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
