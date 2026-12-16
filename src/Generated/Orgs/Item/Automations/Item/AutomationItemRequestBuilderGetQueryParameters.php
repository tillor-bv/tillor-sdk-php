<?php

namespace Tillor\Generated\Orgs\Item\Automations\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets an automation with its flow definition. Needs automations:read (viewing) or automations:write (changing).
*/
class AutomationItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new AutomationItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
