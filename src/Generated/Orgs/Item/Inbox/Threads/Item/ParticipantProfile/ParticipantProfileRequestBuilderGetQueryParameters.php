<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\ParticipantProfile;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Returns enriched participant profile details for the inbox context panel, including external profile links when available.
*/
class ParticipantProfileRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new ParticipantProfileRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
