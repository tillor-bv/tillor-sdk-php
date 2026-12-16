<?php

namespace Tillor\Generated\Orgs\Item\Customers\OutstandingConsumption;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class OutstandingConsumptionRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var OutstandingConsumptionRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?OutstandingConsumptionRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new OutstandingConsumptionRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param OutstandingConsumptionRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?OutstandingConsumptionRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new OutstandingConsumptionRequestBuilderGetQueryParameters.
     * @param bool|null $autoBillEnabled 
     * @param string|null $customerType 
     * @param bool|null $hasElectricityOutstanding 
     * @param bool|null $hasGasOutstanding 
     * @param bool|null $hasWaterOutstanding 
     * @param int|null $lastUtilityInvoiceMinDaysAgo 
     * @param float|null $limit 
     * @param float|null $page 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @return OutstandingConsumptionRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $autoBillEnabled = null, ?string $customerType = null, ?bool $hasElectricityOutstanding = null, ?bool $hasGasOutstanding = null, ?bool $hasWaterOutstanding = null, ?int $lastUtilityInvoiceMinDaysAgo = null, ?float $limit = null, ?float $page = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null): OutstandingConsumptionRequestBuilderGetQueryParameters {
        return new OutstandingConsumptionRequestBuilderGetQueryParameters($autoBillEnabled, $customerType, $hasElectricityOutstanding, $hasGasOutstanding, $hasWaterOutstanding, $lastUtilityInvoiceMinDaysAgo, $limit, $page, $sortBy, $sortDir);
    }

}
