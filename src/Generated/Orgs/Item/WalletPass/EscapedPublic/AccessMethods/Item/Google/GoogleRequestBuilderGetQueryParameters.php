<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\Item\Google;

/**
 * Issues a Save to Google Wallet JWT when the query parameter v contains a valid personal-view token, then redirects to Google Wallet.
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
