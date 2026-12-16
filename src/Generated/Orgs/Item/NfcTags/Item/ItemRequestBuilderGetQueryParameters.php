<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets an NFC tag by its ID. Use include parameter to include relations like customer.
*/
class ItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new ItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
