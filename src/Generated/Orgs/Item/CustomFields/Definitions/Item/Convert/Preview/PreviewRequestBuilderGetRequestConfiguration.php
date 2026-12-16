<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item\Convert\Preview;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PreviewRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PreviewRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PreviewRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PreviewRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PreviewRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PreviewRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PreviewRequestBuilderGetQueryParameters.
     * @param bool|null $createEnumFromValues 
     * @param string|null $enumId 
     * @param string|null $memberPath 
     * @param GetTypeQueryParameterType|null $type 
     * @return PreviewRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $createEnumFromValues = null, ?string $enumId = null, ?string $memberPath = null, ?GetTypeQueryParameterType $type = null): PreviewRequestBuilderGetQueryParameters {
        return new PreviewRequestBuilderGetQueryParameters($createEnumFromValues, $enumId, $memberPath, $type);
    }

}
