<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\Item\Installed;

/**
 * Returns whether an Apple Wallet pass for this access method has been added on at least one device (PassKit device registration). Requires a valid personal-view token in query parameter v.
*/
class InstalledRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $v 
    */
    public ?string $v = null;
    
    /**
     * Instantiates a new InstalledRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $v 
    */
    public function __construct(?string $v = null) {
        $this->v = $v;
    }

}
