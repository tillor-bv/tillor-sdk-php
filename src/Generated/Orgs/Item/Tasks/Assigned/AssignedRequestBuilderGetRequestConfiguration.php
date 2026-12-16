<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Assigned;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AssignedRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AssignedRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AssignedRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AssignedRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AssignedRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AssignedRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AssignedRequestBuilderGetQueryParameters.
     * @param string|null $assigneeId 
     * @param int|null $limit 
     * @param bool|null $openOnly 
     * @return AssignedRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $assigneeId = null, ?int $limit = null, ?bool $openOnly = null): AssignedRequestBuilderGetQueryParameters {
        return new AssignedRequestBuilderGetQueryParameters($assigneeId, $limit, $openOnly);
    }

}
