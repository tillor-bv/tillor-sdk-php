<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\ParticipantAvatar;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ParticipantAvatarRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ParticipantAvatarRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ParticipantAvatarRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ParticipantAvatarRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ParticipantAvatarRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ParticipantAvatarRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ParticipantAvatarRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return ParticipantAvatarRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): ParticipantAvatarRequestBuilderGetQueryParameters {
        return new ParticipantAvatarRequestBuilderGetQueryParameters($escapedInclude);
    }

}
