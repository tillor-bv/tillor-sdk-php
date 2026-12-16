<?php

namespace Tillor\Generated\Orgs\Item\Payments\Unassigned;

/**
 * Lists payments that can be assigned to an invoice. Returns transferrable payments (Mollie synced, Ponto transactions, external MANUAL) in PAID status that have no invoice assigned.
*/
class UnassignedRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * Instantiates a new UnassignedRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $customerId 
     * @param float|null $limit 
    */
    public function __construct(?string $customerId = null, ?float $limit = null) {
        $this->customerId = $customerId;
        $this->limit = $limit;
    }

}
