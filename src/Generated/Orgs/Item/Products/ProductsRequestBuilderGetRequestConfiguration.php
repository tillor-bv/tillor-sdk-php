<?php

namespace Tillor\Generated\Orgs\Item\Products;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ProductsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ProductsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ProductsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ProductsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ProductsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ProductsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ProductsRequestBuilderGetQueryParameters.
     * @param float|null $amountPerUnit 
     * @param string|null $auditLogId 
     * @param string|null $configuredActionId 
     * @param string|null $configuredActionType 
     * @param string|null $createdAt 
     * @param string|null $customFields 
     * @param string|null $description 
     * @param bool|null $disabled 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $extendOccupationId 
     * @param bool|null $guardCustomerLedgerBalance 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasConfiguredActions 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasExtendOccupations 
     * @param bool|null $hasItems 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoConfiguredActions 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoExtendOccupations 
     * @param bool|null $hasNoItems 
     * @param bool|null $hasNoPriceChanges 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasPriceChanges 
     * @param bool|null $hasTasks 
     * @param string|null $invoiceDescription 
     * @param string|null $itemId 
     * @param float|null $ledger 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $meterConsumptionCustomerType 
     * @param string|null $meterConsumptionMeterType 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $priceChangeId 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $taskId 
     * @param float|null $taxPercentage 
     * @param string|null $taxRegime 
     * @param string|null $updatedAt 
     * @param string|null $vat 
     * @return ProductsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?float $amountPerUnit = null, ?string $auditLogId = null, ?string $configuredActionId = null, ?string $configuredActionType = null, ?string $createdAt = null, ?string $customFields = null, ?string $description = null, ?bool $disabled = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $extendOccupationId = null, ?bool $guardCustomerLedgerBalance = null, ?bool $hasAuditLogs = null, ?bool $hasConfiguredActions = null, ?bool $hasEventLogs = null, ?bool $hasExtendOccupations = null, ?bool $hasItems = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoConfiguredActions = null, ?bool $hasNoEventLogs = null, ?bool $hasNoExtendOccupations = null, ?bool $hasNoItems = null, ?bool $hasNoPriceChanges = null, ?bool $hasNoTasks = null, ?bool $hasPriceChanges = null, ?bool $hasTasks = null, ?string $invoiceDescription = null, ?string $itemId = null, ?float $ledger = null, ?int $limit = null, ?string $metadata = null, ?string $meterConsumptionCustomerType = null, ?string $meterConsumptionMeterType = null, ?string $name = null, ?int $page = null, ?string $priceChangeId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $taskId = null, ?float $taxPercentage = null, ?string $taxRegime = null, ?string $updatedAt = null, ?string $vat = null): ProductsRequestBuilderGetQueryParameters {
        return new ProductsRequestBuilderGetQueryParameters($amountPerUnit, $auditLogId, $configuredActionId, $configuredActionType, $createdAt, $customFields, $description, $disabled, $escapedInclude, $eventLogId, $extendOccupationId, $guardCustomerLedgerBalance, $hasAuditLogs, $hasConfiguredActions, $hasEventLogs, $hasExtendOccupations, $hasItems, $hasNoAuditLogs, $hasNoConfiguredActions, $hasNoEventLogs, $hasNoExtendOccupations, $hasNoItems, $hasNoPriceChanges, $hasNoTasks, $hasPriceChanges, $hasTasks, $invoiceDescription, $itemId, $ledger, $limit, $metadata, $meterConsumptionCustomerType, $meterConsumptionMeterType, $name, $page, $priceChangeId, $search, $sortBy, $sortDir, $taskId, $taxPercentage, $taxRegime, $updatedAt, $vat);
    }

}
