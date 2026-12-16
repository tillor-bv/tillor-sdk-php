<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a payment report by its ID with associated payments.
*/
class PaymentReportsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new PaymentReportsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
