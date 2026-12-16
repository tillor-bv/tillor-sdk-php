<?php

namespace Tillor\Generated\Orgs\Item\Holidays;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class HolidaysRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var HolidaysRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?HolidaysRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new HolidaysRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param HolidaysRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?HolidaysRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new HolidaysRequestBuilderGetQueryParameters.
     * @param string|null $countryIsoCode 
     * @param string|null $groupCode 
     * @param GetKindQueryParameterType|null $kind 
     * @param string|null $languageIsoCode 
     * @param string|null $subdivisionCode 
     * @param string|null $validFrom 
     * @param string|null $validTo 
     * @return HolidaysRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $countryIsoCode = null, ?string $groupCode = null, ?GetKindQueryParameterType $kind = null, ?string $languageIsoCode = null, ?string $subdivisionCode = null, ?string $validFrom = null, ?string $validTo = null): HolidaysRequestBuilderGetQueryParameters {
        return new HolidaysRequestBuilderGetQueryParameters($countryIsoCode, $groupCode, $kind, $languageIsoCode, $subdivisionCode, $validFrom, $validTo);
    }

}
