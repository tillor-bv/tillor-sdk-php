<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\References;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ReferencesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ReferencesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ReferencesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ReferencesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ReferencesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ReferencesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ReferencesRequestBuilderGetQueryParameters.
     * @param string|null $ids 
     * @param GetTargetQueryParameterType|null $target 
     * @return ReferencesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $ids = null, ?GetTargetQueryParameterType $target = null): ReferencesRequestBuilderGetQueryParameters {
        return new ReferencesRequestBuilderGetQueryParameters($ids, $target);
    }

}
