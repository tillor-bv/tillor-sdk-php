<?php

namespace Tillor\Generated\Orgs\Item\Attachments\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Retrieves an attachment by its ID. Needs read access to what it belongs to, as for the list.
*/
class AttachmentItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new AttachmentItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
