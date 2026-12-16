<?php

namespace Tillor\Generated\Orgs\Item\NfcTagTransactions\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets an NFC tag transaction by its ID. Use include parameter to include relations like nfcTag, controller.
*/
class NfcTagTransactionsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new NfcTagTransactionsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
