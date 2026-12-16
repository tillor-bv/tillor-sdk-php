<?php

namespace Tillor\Generated\Orgs\Item\Addresses\Suggestions;

/**
 * Completes a partly typed postal address from OpenStreetMap data (Geoapify, or the public Photon instance without a key), nearest to the organization map center first. Returns an empty list when the lookup service is unavailable.
*/
class SuggestionsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $city 
    */
    public ?string $city = null;
    
    /**
     * @var string|null $countryCode 
    */
    public ?string $countryCode = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var GetModeQueryParameterType|null $mode 
    */
    public ?GetModeQueryParameterType $mode = null;
    
    /**
     * @var string|null $query 
    */
    public ?string $query = null;
    
    /**
     * @var string|null $zipCode 
    */
    public ?string $zipCode = null;
    
    /**
     * Instantiates a new SuggestionsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $city 
     * @param string|null $countryCode 
     * @param int|null $limit 
     * @param GetModeQueryParameterType|null $mode 
     * @param string|null $query 
     * @param string|null $zipCode 
    */
    public function __construct(?string $city = null, ?string $countryCode = null, ?int $limit = null, ?GetModeQueryParameterType $mode = null, ?string $query = null, ?string $zipCode = null) {
        $this->city = $city;
        $this->countryCode = $countryCode;
        $this->limit = $limit;
        $this->mode = $mode;
        $this->query = $query;
        $this->zipCode = $zipCode;
    }

}
