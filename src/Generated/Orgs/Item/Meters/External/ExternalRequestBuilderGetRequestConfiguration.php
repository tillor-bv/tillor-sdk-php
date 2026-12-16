<?php

namespace Tillor\Generated\Orgs\Item\Meters\External;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ExternalRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ExternalRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ExternalRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ExternalRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ExternalRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ExternalRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ExternalRequestBuilderGetQueryParameters.
     * @param bool|null $excludeExisting 
     * @param string|null $includeSerials 
     * @param GetProviderQueryParameterType|null $provider 
     * @return ExternalRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $excludeExisting = null, ?string $includeSerials = null, ?GetProviderQueryParameterType $provider = null): ExternalRequestBuilderGetQueryParameters {
        return new ExternalRequestBuilderGetQueryParameters($excludeExisting, $includeSerials, $provider);
    }

}
