<?php

namespace Tillor\Generated\Orgs\Item\Peppol\Directory\Lookup\Customer;

/**
 * Directory lookup by customer VAT (sanitized; FR VAT check digits stripped to SIREN). Provider is selected via PEPPOL_DIRECTORY_PROVIDER.
*/
class CustomerRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * Instantiates a new CustomerRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $customerId 
    */
    public function __construct(?string $customerId = null) {
        $this->customerId = $customerId;
    }

}
