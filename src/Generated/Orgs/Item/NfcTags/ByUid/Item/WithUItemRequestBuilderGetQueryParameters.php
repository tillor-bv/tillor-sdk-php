<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\ByUid\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets an NFC tag by hardware UID. Use include for relations like customer.
*/
class WithUItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new WithUItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
