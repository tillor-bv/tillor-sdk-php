<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Invoices\ExtendOccupationCreditSources;

/**
 * Lists the customer's booked extend-occupation lines on a terrain that a credit line can credit, with unit price, VAT and the quantity and amount still creditable.
*/
class ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $excludeInvoiceId 
    */
    public ?string $excludeInvoiceId = null;
    
    /**
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * Instantiates a new ExtendOccupationCreditSourcesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $excludeInvoiceId 
     * @param string|null $terrainId 
    */
    public function __construct(?string $excludeInvoiceId = null, ?string $terrainId = null) {
        $this->excludeInvoiceId = $excludeInvoiceId;
        $this->terrainId = $terrainId;
    }

}
