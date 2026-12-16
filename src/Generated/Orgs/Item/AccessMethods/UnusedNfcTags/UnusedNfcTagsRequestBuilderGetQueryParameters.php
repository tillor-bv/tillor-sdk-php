<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\UnusedNfcTags;

/**
 * Returns NFC tags from the card registry that are not assigned to any access method. Optionally include a specific value (e.g. current selection) in the list.
*/
class UnusedNfcTagsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $includeValue 
    */
    public ?string $includeValue = null;
    
    /**
     * Instantiates a new UnusedNfcTagsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $includeValue 
    */
    public function __construct(?string $includeValue = null) {
        $this->includeValue = $includeValue;
    }

}
