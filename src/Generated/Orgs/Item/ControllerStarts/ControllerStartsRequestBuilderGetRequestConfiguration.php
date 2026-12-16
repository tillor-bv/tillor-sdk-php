<?php

namespace Tillor\Generated\Orgs\Item\ControllerStarts;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ControllerStartsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ControllerStartsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ControllerStartsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ControllerStartsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ControllerStartsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ControllerStartsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ControllerStartsRequestBuilderGetQueryParameters.
     * @param string|null $controllerId 
     * @param int|null $limit 
     * @param string|null $occurredAt 
     * @param int|null $page 
     * @param string|null $paymentPointId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $source 
     * @param string|null $status 
     * @return ControllerStartsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $controllerId = null, ?int $limit = null, ?string $occurredAt = null, ?int $page = null, ?string $paymentPointId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $status = null): ControllerStartsRequestBuilderGetQueryParameters {
        return new ControllerStartsRequestBuilderGetQueryParameters($controllerId, $limit, $occurredAt, $page, $paymentPointId, $sortBy, $sortDir, $source, $status);
    }

}
