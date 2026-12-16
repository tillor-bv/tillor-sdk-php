<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\UnusedNfcTags;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class UnusedNfcTagsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var UnusedNfcTagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?UnusedNfcTagsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new UnusedNfcTagsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param UnusedNfcTagsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?UnusedNfcTagsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new UnusedNfcTagsRequestBuilderGetQueryParameters.
     * @param string|null $includeValue 
     * @return UnusedNfcTagsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $includeValue = null): UnusedNfcTagsRequestBuilderGetQueryParameters {
        return new UnusedNfcTagsRequestBuilderGetQueryParameters($includeValue);
    }

}
