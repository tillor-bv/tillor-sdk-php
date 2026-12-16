<?php

namespace Tillor\Generated\Orgs\Item\Booking\Requests;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class RequestsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var RequestsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?RequestsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new RequestsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param RequestsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?RequestsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new RequestsRequestBuilderGetQueryParameters.
     * @param int|null $limit 
     * @param GetStatusQueryParameterType|null $status 
     * @return RequestsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?int $limit = null, ?GetStatusQueryParameterType $status = null): RequestsRequestBuilderGetQueryParameters {
        return new RequestsRequestBuilderGetQueryParameters($limit, $status);
    }

}
