<?php

namespace Tillor\Generated\Map\Overlay\Item\Item\Item;

/**
 * Returns an organization-specific overlay tile for the given coordinates and style
*/
class WithZItemRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $orgId 
    */
    public ?string $orgId = null;
    
    /**
     * @var string|null $style 
    */
    public ?string $style = null;
    
    /**
     * Instantiates a new WithZItemRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $orgId 
     * @param string|null $style 
    */
    public function __construct(?string $orgId = null, ?string $style = null) {
        $this->orgId = $orgId;
        $this->style = $style;
    }

}
