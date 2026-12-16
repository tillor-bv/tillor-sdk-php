<?php

namespace Tillor\Generated\Orgs\Item\Meters\ConsumptionTrends;

use DateTime;

/**
 * Returns park-wide consumption trends grouped per meter type, derived from meter readings, optionally narrowed by meter type and provider.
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
     * @var string|null $providers 
    */
    public ?string $providers = null;
    
    /**
     * @var DateTime|null $start 
    */
    public ?DateTime $start = null;
    
    /**
     * @var string|null $types 
    */
    public ?string $types = null;
    
    /**
     * Instantiates a new ConsumptionTrendsRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $end 
     * @param GetGranularityQueryParameterType|null $granularity 
     * @param string|null $providers 
     * @param DateTime|null $start 
     * @param string|null $types 
    */
    public function __construct(?DateTime $end = null, ?GetGranularityQueryParameterType $granularity = null, ?string $providers = null, ?DateTime $start = null, ?string $types = null) {
        $this->end = $end;
        $this->granularity = $granularity;
        $this->providers = $providers;
        $this->start = $start;
        $this->types = $types;
    }

}
