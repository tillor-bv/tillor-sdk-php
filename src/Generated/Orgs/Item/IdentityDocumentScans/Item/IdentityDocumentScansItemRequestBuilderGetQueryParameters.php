<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets an identity document scan by its ID.
*/
class IdentityDocumentScansItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new IdentityDocumentScansItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
