<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Open;

/**
 * Lists the open tasks linked to one customer, terrain, meter, invoice, reservation or product, in the same order as List Tasks.
*/
class OpenRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var string|null $meterId 
    */
    public ?string $meterId = null;
    
    /**
     * @var string|null $productId 
    */
    public ?string $productId = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
    /**
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * Instantiates a new OpenRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $customerId 
     * @param string|null $invoiceId 
     * @param string|null $meterId 
     * @param string|null $productId 
     * @param string|null $reservationId 
     * @param string|null $terrainId 
    */
    public function __construct(?string $customerId = null, ?string $invoiceId = null, ?string $meterId = null, ?string $productId = null, ?string $reservationId = null, ?string $terrainId = null) {
        $this->customerId = $customerId;
        $this->invoiceId = $invoiceId;
        $this->meterId = $meterId;
        $this->productId = $productId;
        $this->reservationId = $reservationId;
        $this->terrainId = $terrainId;
    }

}
