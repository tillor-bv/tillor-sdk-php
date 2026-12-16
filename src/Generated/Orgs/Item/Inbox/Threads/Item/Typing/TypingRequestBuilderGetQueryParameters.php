<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Typing;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Returns whether the visitor or staff side (including the AI assistant) is currently typing in the thread.
*/
class TypingRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new TypingRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
