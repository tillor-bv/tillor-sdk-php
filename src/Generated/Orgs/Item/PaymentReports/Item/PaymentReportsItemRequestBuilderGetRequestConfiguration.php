<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PaymentReportsItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PaymentReportsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PaymentReportsItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PaymentReportsItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PaymentReportsItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PaymentReportsItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PaymentReportsItemRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return PaymentReportsItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): PaymentReportsItemRequestBuilderGetQueryParameters {
        return new PaymentReportsItemRequestBuilderGetQueryParameters($escapedInclude);
    }

}
