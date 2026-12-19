<?php

namespace Tillor\Generated\Orgs\Item\Webhooks\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets a webhook by ID. `signingSecret` holds only its last four characters.
*/
class WebhooksItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new WebhooksItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
