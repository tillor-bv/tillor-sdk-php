<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\Item;

/**
 * Issues a signed .pkpass when the query parameter v contains a valid personal-view token.
*/
class AccessMethodsItemRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $v 
    */
    public ?string $v = null;
    
    /**
     * Instantiates a new AccessMethodsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $v 
    */
    public function __construct(?string $v = null) {
        $this->v = $v;
    }

}
