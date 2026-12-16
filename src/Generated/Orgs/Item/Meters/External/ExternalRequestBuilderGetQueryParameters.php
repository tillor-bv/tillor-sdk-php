<?php

namespace Tillor\Generated\Orgs\Item\Meters\External;

/**
 * Lists external meters from a specific provider.
*/
class ExternalRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $excludeExisting 
    */
    public ?bool $excludeExisting = null;
    
    /**
     * @var string|null $includeSerials 
    */
    public ?string $includeSerials = null;
    
    /**
     * @var GetProviderQueryParameterType|null $provider 
    */
    public ?GetProviderQueryParameterType $provider = null;
    
    /**
     * Instantiates a new ExternalRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $excludeExisting 
     * @param string|null $includeSerials 
     * @param GetProviderQueryParameterType|null $provider 
    */
    public function __construct(?bool $excludeExisting = null, ?string $includeSerials = null, ?GetProviderQueryParameterType $provider = null) {
        $this->excludeExisting = $excludeExisting;
        $this->includeSerials = $includeSerials;
        $this->provider = $provider;
    }

}
