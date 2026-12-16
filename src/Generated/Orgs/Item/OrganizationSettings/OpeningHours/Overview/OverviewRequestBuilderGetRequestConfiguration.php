<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours\Overview;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class OverviewRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var OverviewRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?OverviewRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new OverviewRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param OverviewRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?OverviewRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new OverviewRequestBuilderGetQueryParameters.
     * @param string|null $languageIsoCode 
     * @return OverviewRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $languageIsoCode = null): OverviewRequestBuilderGetQueryParameters {
        return new OverviewRequestBuilderGetQueryParameters($languageIsoCode);
    }

}
