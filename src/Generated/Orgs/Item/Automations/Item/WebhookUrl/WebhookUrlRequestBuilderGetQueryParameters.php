<?php

namespace Tillor\Generated\Orgs\Item\Automations\Item\WebhookUrl;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets the secret address that starts an automation whose trigger is an incoming webhook. Null for other triggers. Needs automations:read (viewing) or automations:write (changing).
*/
class WebhookUrlRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new WebhookUrlRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
