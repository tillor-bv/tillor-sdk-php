<?php

namespace Tillor\Generated\Orgs\Item\Terminals;

/**
 * Lists all payment terminals.
*/
class TerminalsRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $activeOnly 
    */
    public ?bool $activeOnly = null;
    
    /**
     * Instantiates a new TerminalsRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $activeOnly 
    */
    public function __construct(?bool $activeOnly = null) {
        $this->activeOnly = $activeOnly;
    }

}
