<?php

namespace Tillor\Generated\Map\Tiles\Item\Item\Item;

/**
 * Returns a map tile for the given coordinates and style
*/
class WithZItemRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $style 
    */
    public ?string $style = null;
    
    /**
     * Instantiates a new WithZItemRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $style 
    */
    public function __construct(?string $style = null) {
        $this->style = $style;
    }

}
