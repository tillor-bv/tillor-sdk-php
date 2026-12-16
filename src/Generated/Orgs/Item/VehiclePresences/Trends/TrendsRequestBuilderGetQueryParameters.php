<?php

namespace Tillor\Generated\Orgs\Item\VehiclePresences\Trends;

use DateTime;

/**
 * Returns park occupancy trends derived from LPR reads at barriers: an entries/exits/occupancy series bucketed per hour or day in the organization timezone, an hour-of-day profile for spotting popular hours, and range totals
*/
class TrendsRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $end 
    */
    public ?DateTime $end = null;
    
    /**
     * @var DateTime|null $start 
    */
    public ?DateTime $start = null;
    
    /**
     * Instantiates a new TrendsRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $end 
     * @param DateTime|null $start 
    */
    public function __construct(?DateTime $end = null, ?DateTime $start = null) {
        $this->end = $end;
        $this->start = $start;
    }

}
