<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Shares;

/**
 * Lists this user's share links for their assigned tasks, or for one saved view, including links that have been invalidated.
*/
class SharesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $viewId 
    */
    public ?string $viewId = null;
    
    /**
     * Instantiates a new SharesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $viewId 
    */
    public function __construct(?string $viewId = null) {
        $this->viewId = $viewId;
    }

}
