<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\NfcTags\Item;

/**
 * Issues the signed .pkpass of a virtual NFC tag when the query parameter v holds the tag's validation code. One pass per tag: adding it again reinstalls the same pass.
*/
class NfcTagsItemRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $v 
    */
    public ?string $v = null;
    
    /**
     * Instantiates a new NfcTagsItemRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $v 
    */
    public function __construct(?string $v = null) {
        $this->v = $v;
    }

}
