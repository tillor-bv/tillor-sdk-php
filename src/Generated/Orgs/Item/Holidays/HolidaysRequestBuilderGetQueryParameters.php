<?php

namespace Tillor\Generated\Orgs\Item\Holidays;

/**
 * Lists public or school holidays for the organization country and locale from OpenHolidays API. Country and language default from organization settings; optional overrides apply per request.
*/
class HolidaysRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $countryIsoCode 
    */
    public ?string $countryIsoCode = null;
    
    /**
     * @var string|null $groupCode 
    */
    public ?string $groupCode = null;
    
    /**
     * @var GetKindQueryParameterType|null $kind 
    */
    public ?GetKindQueryParameterType $kind = null;
    
    /**
     * @var string|null $languageIsoCode 
    */
    public ?string $languageIsoCode = null;
    
    /**
     * @var string|null $subdivisionCode 
    */
    public ?string $subdivisionCode = null;
    
    /**
     * @var string|null $validFrom 
    */
    public ?string $validFrom = null;
    
    /**
     * @var string|null $validTo 
    */
    public ?string $validTo = null;
    
    /**
     * Instantiates a new HolidaysRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $countryIsoCode 
     * @param string|null $groupCode 
     * @param GetKindQueryParameterType|null $kind 
     * @param string|null $languageIsoCode 
     * @param string|null $subdivisionCode 
     * @param string|null $validFrom 
     * @param string|null $validTo 
    */
    public function __construct(?string $countryIsoCode = null, ?string $groupCode = null, ?GetKindQueryParameterType $kind = null, ?string $languageIsoCode = null, ?string $subdivisionCode = null, ?string $validFrom = null, ?string $validTo = null) {
        $this->countryIsoCode = $countryIsoCode;
        $this->groupCode = $groupCode;
        $this->kind = $kind;
        $this->languageIsoCode = $languageIsoCode;
        $this->subdivisionCode = $subdivisionCode;
        $this->validFrom = $validFrom;
        $this->validTo = $validTo;
    }

}
