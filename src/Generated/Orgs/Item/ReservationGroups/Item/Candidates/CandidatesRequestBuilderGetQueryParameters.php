<?php

namespace Tillor\Generated\Orgs\Item\ReservationGroups\Item\Candidates;

/**
 * Ungrouped, live reservations around the group's dates; `search` matches number, reference or guest.
*/
class CandidatesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * Instantiates a new CandidatesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $search 
    */
    public function __construct(?string $search = null) {
        $this->search = $search;
    }

}
