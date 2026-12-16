<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\ParticipantProfile;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ParticipantProfileRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ParticipantProfileRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ParticipantProfileRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ParticipantProfileRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ParticipantProfileRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ParticipantProfileRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ParticipantProfileRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return ParticipantProfileRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): ParticipantProfileRequestBuilderGetQueryParameters {
        return new ParticipantProfileRequestBuilderGetQueryParameters($escapedInclude);
    }

}
