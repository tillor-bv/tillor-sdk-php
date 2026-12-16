<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Returns one signature request, optionally with its customer, documents, signers or fields.
*/
class WithRequestItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new WithRequestItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
