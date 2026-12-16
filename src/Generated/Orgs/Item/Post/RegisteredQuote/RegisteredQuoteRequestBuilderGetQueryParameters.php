<?php

namespace Tillor\Generated\Orgs\Item\Post\RegisteredQuote;

/**
 * Returns Pingen postage quotes for a destination country: standard post cost and, when available, the extra cost for registered mail with receipt confirmation.
*/
class RegisteredQuoteRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $country 
    */
    public ?string $country = null;
    
    /**
     * @var string|null $zipCode 
    */
    public ?string $zipCode = null;
    
    /**
     * Instantiates a new RegisteredQuoteRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $country 
     * @param string|null $zipCode 
    */
    public function __construct(?string $country = null, ?string $zipCode = null) {
        $this->country = $country;
        $this->zipCode = $zipCode;
    }

}
