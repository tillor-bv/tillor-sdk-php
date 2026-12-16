<?php

namespace Tillor\Generated\Orgs\Item\Automations\Item\WebhookUrl;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WebhookUrlRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WebhookUrlRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WebhookUrlRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WebhookUrlRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WebhookUrlRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WebhookUrlRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WebhookUrlRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return WebhookUrlRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): WebhookUrlRequestBuilderGetQueryParameters {
        return new WebhookUrlRequestBuilderGetQueryParameters($escapedInclude);
    }

}
