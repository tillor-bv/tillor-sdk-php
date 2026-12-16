<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\NfcTags\Item\Google;

/**
 * Redirects to Save to Google Wallet for a virtual NFC tag's Smart Tap pass when the query parameter v holds the tag's validation code.
*/
class GoogleRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $v 
    */
    public ?string $v = null;
    
    /**
     * Instantiates a new GoogleRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $v 
    */
    public function __construct(?string $v = null) {
        $this->v = $v;
    }

}
