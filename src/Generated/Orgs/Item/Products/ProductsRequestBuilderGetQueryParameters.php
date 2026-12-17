<?php

namespace Tillor\Generated\Orgs\Item\Products;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists all products with optional filtering and sorting. Filter by configured side-effect type via `configuredActionType` (include `null` for products without actions).
*/
class ProductsRequestBuilderGetQueryParameters 
{
    /**
     * @var float|null $amountPerUnit 
    */
    public ?float $amountPerUnit = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $configuredActionId 
    */
    public ?string $configuredActionId = null;
    
    /**
     * @var string|null $configuredActionType 
    */
    public ?string $configuredActionType = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customFields 
    */
    public ?string $customFields = null;
    
    /**
     * @var string|null $description 
    */
    public ?string $description = null;
    
    /**
     * @var bool|null $disabled 
    */
    public ?bool $disabled = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var string|null $extendOccupationId 
    */
    public ?string $extendOccupationId = null;
    
    /**
     * @var bool|null $guardCustomerLedgerBalance 
    */
    public ?bool $guardCustomerLedgerBalance = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasConfiguredActions 
    */
    public ?bool $hasConfiguredActions = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasExtendOccupations 
    */
    public ?bool $hasExtendOccupations = null;
    
    /**
     * @var bool|null $hasItems 
    */
    public ?bool $hasItems = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoConfiguredActions 
    */
    public ?bool $hasNoConfiguredActions = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoExtendOccupations 
    */
    public ?bool $hasNoExtendOccupations = null;
    
    /**
     * @var bool|null $hasNoItems 
    */
    public ?bool $hasNoItems = null;
    
    /**
     * @var bool|null $hasNoPriceChanges 
    */
    public ?bool $hasNoPriceChanges = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasPriceChanges 
    */
    public ?bool $hasPriceChanges = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var string|null $invoiceDescription 
    */
    public ?string $invoiceDescription = null;
    
    /**
     * @var string|null $itemId 
    */
    public ?string $itemId = null;
    
    /**
     * @var float|null $ledger 
    */
    public ?float $ledger = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $meterConsumptionCustomerType 
    */
    public ?string $meterConsumptionCustomerType = null;
    
    /**
     * @var string|null $meterConsumptionMeterType 
    */
    public ?string $meterConsumptionMeterType = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $priceChangeId 
    */
    public ?string $priceChangeId = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var float|null $taxPercentage 
    */
    public ?float $taxPercentage = null;
    
    /**
     * @var string|null $taxRegime 
    */
    public ?string $taxRegime = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $vat 
    */
    public ?string $vat = null;
    
    /**
     * Instantiates a new ProductsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?float $amountPerUnit = null, ?string $auditLogId = null, ?string $configuredActionId = null, ?string $configuredActionType = null, ?string $createdAt = null, ?string $customFields = null, ?string $description = null, ?bool $disabled = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $extendOccupationId = null, ?bool $guardCustomerLedgerBalance = null, ?bool $hasAuditLogs = null, ?bool $hasConfiguredActions = null, ?bool $hasEventLogs = null, ?bool $hasExtendOccupations = null, ?bool $hasItems = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoConfiguredActions = null, ?bool $hasNoEventLogs = null, ?bool $hasNoExtendOccupations = null, ?bool $hasNoItems = null, ?bool $hasNoPriceChanges = null, ?bool $hasNoTasks = null, ?bool $hasPriceChanges = null, ?bool $hasTasks = null, ?string $invoiceDescription = null, ?string $itemId = null, ?float $ledger = null, ?int $limit = null, ?string $metadata = null, ?string $meterConsumptionCustomerType = null, ?string $meterConsumptionMeterType = null, ?string $name = null, ?int $page = null, ?string $priceChangeId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $taskId = null, ?float $taxPercentage = null, ?string $taxRegime = null, ?string $updatedAt = null, ?string $vat = null) {
        $this->amountPerUnit = $amountPerUnit;
        $this->auditLogId = $auditLogId;
        $this->configuredActionId = $configuredActionId;
        $this->configuredActionType = $configuredActionType;
        $this->createdAt = $createdAt;
        $this->customFields = $customFields;
        $this->description = $description;
        $this->disabled = $disabled;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->extendOccupationId = $extendOccupationId;
        $this->guardCustomerLedgerBalance = $guardCustomerLedgerBalance;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasConfiguredActions = $hasConfiguredActions;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasExtendOccupations = $hasExtendOccupations;
        $this->hasItems = $hasItems;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoConfiguredActions = $hasNoConfiguredActions;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoExtendOccupations = $hasNoExtendOccupations;
        $this->hasNoItems = $hasNoItems;
        $this->hasNoPriceChanges = $hasNoPriceChanges;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasPriceChanges = $hasPriceChanges;
        $this->hasTasks = $hasTasks;
        $this->invoiceDescription = $invoiceDescription;
        $this->itemId = $itemId;
        $this->ledger = $ledger;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->meterConsumptionCustomerType = $meterConsumptionCustomerType;
        $this->meterConsumptionMeterType = $meterConsumptionMeterType;
        $this->name = $name;
        $this->page = $page;
        $this->priceChangeId = $priceChangeId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->taskId = $taskId;
        $this->taxPercentage = $taxPercentage;
        $this->taxRegime = $taxRegime;
        $this->updatedAt = $updatedAt;
        $this->vat = $vat;
    }

}
