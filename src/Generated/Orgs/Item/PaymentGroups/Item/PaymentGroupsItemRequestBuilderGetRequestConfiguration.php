<?php

namespace Tillor\Generated\Orgs\Item\PaymentGroups\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PaymentGroupsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PaymentGroupsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PaymentGroupsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PaymentGroupsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PaymentGroupsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PaymentGroupsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PaymentGroupsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param bool|null $withStats 
     * @return PaymentGroupsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null, ?bool $withStats = null): PaymentGroupsItemRequestBuilderGetQueryParameters {
        return new PaymentGroupsItemRequestBuilderGetQueryParameters($escapedInclude, $withStats);
    }

}
