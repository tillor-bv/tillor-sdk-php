<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours;

/**
 * Resolves published opening hours for one civil date (`date`) or an inclusive range (`from` and `to`, max 366 days). Omit the dates to use today in the organization timezone. Exceptions override seasonal periods, which override the regular weekly hours. Public holidays overlapping the range are included (`holidays` and `items[].holiday`). Optional `languageIsoCode` localizes holiday names. Requires organization:settings:read or organization:settings:write.
*/
class OpeningHoursRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $date 
    */
    public ?string $date = null;
    
    /**
     * @var string|null $from 
    */
    public ?string $from = null;
    
    /**
     * @var string|null $languageIsoCode 
    */
    public ?string $languageIsoCode = null;
    
    /**
     * @var string|null $to 
    */
    public ?string $to = null;
    
    /**
     * Instantiates a new OpeningHoursRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $date 
     * @param string|null $from 
     * @param string|null $languageIsoCode 
     * @param string|null $to 
    */
    public function __construct(?string $date = null, ?string $from = null, ?string $languageIsoCode = null, ?string $to = null) {
        $this->date = $date;
        $this->from = $from;
        $this->languageIsoCode = $languageIsoCode;
        $this->to = $to;
    }

}
