<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\ParticipantAvatar;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Returns the stored participant profile image for an inbox thread when one has been saved.
*/
class ParticipantAvatarRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new ParticipantAvatarRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
