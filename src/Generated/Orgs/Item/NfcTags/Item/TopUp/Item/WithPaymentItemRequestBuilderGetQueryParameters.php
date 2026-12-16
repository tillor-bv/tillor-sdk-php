<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\TopUp\Item;

/**
 * Where a top-up payment stands: open, pending at the provider, settled (paid, invoiced and credited) or failed.
*/
class WithPaymentItemRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $verificationCode 
    */
    public ?string $verificationCode = null;
    
    /**
     * Instantiates a new WithPaymentItemRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $verificationCode 
    */
    public function __construct(?string $verificationCode = null) {
        $this->verificationCode = $verificationCode;
    }

}
