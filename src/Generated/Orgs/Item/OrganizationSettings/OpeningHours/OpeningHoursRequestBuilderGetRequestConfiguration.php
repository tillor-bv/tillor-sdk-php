<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class OpeningHoursRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var OpeningHoursRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?OpeningHoursRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new OpeningHoursRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param OpeningHoursRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?OpeningHoursRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new OpeningHoursRequestBuilderGetQueryParameters.
     * @param string|null $date 
     * @param string|null $from 
     * @param string|null $languageIsoCode 
     * @param string|null $to 
     * @return OpeningHoursRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $date = null, ?string $from = null, ?string $languageIsoCode = null, ?string $to = null): OpeningHoursRequestBuilderGetQueryParameters {
        return new OpeningHoursRequestBuilderGetQueryParameters($date, $from, $languageIsoCode, $to);
    }

}
