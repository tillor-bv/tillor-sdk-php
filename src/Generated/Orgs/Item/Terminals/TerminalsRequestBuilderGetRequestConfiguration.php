<?php

namespace Tillor\Generated\Orgs\Item\Terminals;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TerminalsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TerminalsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TerminalsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TerminalsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TerminalsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TerminalsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TerminalsRequestBuilderGetQueryParameters.
     * @param bool|null $activeOnly 
     * @return TerminalsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $activeOnly = null): TerminalsRequestBuilderGetQueryParameters {
        return new TerminalsRequestBuilderGetQueryParameters($activeOnly);
    }

}
