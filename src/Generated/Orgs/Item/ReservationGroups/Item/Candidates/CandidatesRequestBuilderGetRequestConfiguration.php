<?php

namespace Tillor\Generated\Orgs\Item\ReservationGroups\Item\Candidates;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CandidatesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CandidatesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CandidatesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CandidatesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CandidatesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CandidatesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CandidatesRequestBuilderGetQueryParameters.
     * @param string|null $search 
     * @return CandidatesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $search = null): CandidatesRequestBuilderGetQueryParameters {
        return new CandidatesRequestBuilderGetQueryParameters($search);
    }

}
