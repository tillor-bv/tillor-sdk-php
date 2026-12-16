<?php

namespace Tillor\Generated\Orgs\Item\Weather;

/**
 * Returns stored daily weather for the organization map center between two calendar dates (org timezone). Data is populated by scheduled sync tasks.
*/
class WeatherRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $from 
    */
    public ?string $from = null;
    
    /**
     * @var string|null $to 
    */
    public ?string $to = null;
    
    /**
     * Instantiates a new WeatherRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $from 
     * @param string|null $to 
    */
    public function __construct(?string $from = null, ?string $to = null) {
        $this->from = $from;
        $this->to = $to;
    }

}
