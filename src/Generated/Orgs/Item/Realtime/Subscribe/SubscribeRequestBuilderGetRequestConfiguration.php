<?php

namespace Tillor\Generated\Orgs\Item\Realtime\Subscribe;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class SubscribeRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var SubscribeRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?SubscribeRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new SubscribeRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param SubscribeRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?SubscribeRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new SubscribeRequestBuilderGetQueryParameters.
     * @param GetChannelQueryParameterType|null $channel 
     * @param string|null $events 
     * @return SubscribeRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?GetChannelQueryParameterType $channel = null, ?string $events = null): SubscribeRequestBuilderGetQueryParameters {
        return new SubscribeRequestBuilderGetQueryParameters($channel, $events);
    }

}
