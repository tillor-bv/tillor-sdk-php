<?php

namespace Tillor\Generated\Orgs\Item\PaymentGroups\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves a payment group by its ID, optionally with member payments and assigned invoice. Pass `withStats` (e.g. `true`, `yes`, bare `?withStats`) to add `paymentCount`, `totalAmount`, and `totalAmountRemaining` (when member refunds apply) aggregated across member payments (same fields as the list endpoint).
*/
class PaymentGroupsItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var bool|null $withStats 
    */
    public ?bool $withStats = null;
    
    /**
     * Instantiates a new PaymentGroupsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param bool|null $withStats 
    */
    public function __construct(?array $escapedInclude = null, ?bool $withStats = null) {
        $this->escapedInclude = $escapedInclude?? [];
        $this->withStats = $withStats;
    }

}
