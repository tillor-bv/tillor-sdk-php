<?php

namespace Tillor\Generated\Orgs\Item\InvoiceItems\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Returns a single invoice line item by ID. Optional includes: invoice, product.
*/
class InvoiceItemsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new InvoiceItemsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
