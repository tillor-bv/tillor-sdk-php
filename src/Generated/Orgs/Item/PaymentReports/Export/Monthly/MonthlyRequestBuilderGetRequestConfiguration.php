<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Export\Monthly;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MonthlyRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MonthlyRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MonthlyRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MonthlyRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MonthlyRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MonthlyRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MonthlyRequestBuilderGetQueryParameters.
     * @param int|null $month 
     * @param int|null $period 
     * @param int|null $year 
     * @return MonthlyRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?int $month = null, ?int $period = null, ?int $year = null): MonthlyRequestBuilderGetQueryParameters {
        return new MonthlyRequestBuilderGetQueryParameters($month, $period, $year);
    }

}
