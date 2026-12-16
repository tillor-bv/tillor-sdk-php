<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\Readings;

use DateTime;

/**
 * Gets readings for a meter within an optional date range.
*/
class ReadingsRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $end 
    */
    public ?DateTime $end = null;
    
    /**
     * @var bool|null $includeClosestFallback 
    */
    public ?bool $includeClosestFallback = null;
    
    /**
     * @var bool|null $raw 
    */
    public ?bool $raw = null;
    
    /**
     * @var DateTime|null $start 
    */
    public ?DateTime $start = null;
    
    /**
     * @var DateTime|null $targetDate 
    */
    public ?DateTime $targetDate = null;
    
    /**
     * Instantiates a new ReadingsRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $end 
     * @param bool|null $includeClosestFallback 
     * @param bool|null $raw 
     * @param DateTime|null $start 
     * @param DateTime|null $targetDate 
    */
    public function __construct(?DateTime $end = null, ?bool $includeClosestFallback = null, ?bool $raw = null, ?DateTime $start = null, ?DateTime $targetDate = null) {
        $this->end = $end;
        $this->includeClosestFallback = $includeClosestFallback;
        $this->raw = $raw;
        $this->start = $start;
        $this->targetDate = $targetDate;
    }

}
