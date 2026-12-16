<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours\Overview;

/**
 * Everything a website needs to show opening hours: the regular week and every seasonal period as weekly schedules (`schedules`, the one that applies today marked `current`), and the dates from today through the next six days that deviate from their weekly schedule (`upcoming`): an exception that changes the hours, or a public holiday the park is open on. An exception that matches the normal hours, such as closed on an already closed Sunday, is not listed. Optional `languageIsoCode` localizes holiday names. Requires organization:settings:read or organization:settings:write.
*/
class OverviewRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $languageIsoCode 
    */
    public ?string $languageIsoCode = null;
    
    /**
     * Instantiates a new OverviewRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $languageIsoCode 
    */
    public function __construct(?string $languageIsoCode = null) {
        $this->languageIsoCode = $languageIsoCode;
    }

}
