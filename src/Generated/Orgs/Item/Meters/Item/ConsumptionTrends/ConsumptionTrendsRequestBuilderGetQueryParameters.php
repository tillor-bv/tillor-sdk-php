<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\ConsumptionTrends;

use DateTime;

/**
 * Returns per-day (and, with granularity=hour, per-hour) consumption derived from this meter's readings, plus weekly totals, a trailing baseline, and an elevated-usage signal.
*/
class ConsumptionTrendsRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $end 
    */
    public ?DateTime $end = null;
    
    /**
     * @var GetGranularityQueryParameterType|null $granularity 
    */
    public ?GetGranularityQueryParameterType $granularity = null;
    
    /**
     * @var DateTime|null $start 
    */
    public ?DateTime $start = null;
    
    /**
     * Instantiates a new ConsumptionTrendsRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $end 
     * @param GetGranularityQueryParameterType|null $granularity 
     * @param DateTime|null $start 
    */
    public function __construct(?DateTime $end = null, ?GetGranularityQueryParameterType $granularity = null, ?DateTime $start = null) {
        $this->end = $end;
        $this->granularity = $granularity;
        $this->start = $start;
    }

}
