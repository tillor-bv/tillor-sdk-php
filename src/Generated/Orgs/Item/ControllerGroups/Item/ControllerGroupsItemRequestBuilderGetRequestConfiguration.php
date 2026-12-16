<?php

namespace Tillor\Generated\Orgs\Item\ControllerGroups\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ControllerGroupsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ControllerGroupsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ControllerGroupsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ControllerGroupsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ControllerGroupsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ControllerGroupsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ControllerGroupsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return ControllerGroupsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): ControllerGroupsItemRequestBuilderGetQueryParameters {
        return new ControllerGroupsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
