<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Typing;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TypingRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TypingRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TypingRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TypingRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TypingRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TypingRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TypingRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return TypingRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): TypingRequestBuilderGetQueryParameters {
        return new TypingRequestBuilderGetQueryParameters($escapedInclude);
    }

}
