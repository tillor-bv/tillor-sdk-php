<?php

namespace Tillor\Generated\Orgs\Item\Customers\OutstandingConsumption;

/**
 * Lists customers with outstanding consumption. Supports pagination, sorting, and filters (no water/electricity/gas outstanding, last utility invoice min days ago, automatic billing).
*/
class OutstandingConsumptionRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $autoBillEnabled 
    */
    public ?bool $autoBillEnabled = null;
    
    /**
     * @var string|null $customerType 
    */
    public ?string $customerType = null;
    
    /**
     * @var bool|null $hasElectricityOutstanding 
    */
    public ?bool $hasElectricityOutstanding = null;
    
    /**
     * @var bool|null $hasGasOutstanding 
    */
    public ?bool $hasGasOutstanding = null;
    
    /**
     * @var bool|null $hasWaterOutstanding 
    */
    public ?bool $hasWaterOutstanding = null;
    
    /**
     * @var int|null $lastUtilityInvoiceMinDaysAgo 
    */
    public ?int $lastUtilityInvoiceMinDaysAgo = null;
    
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page 
    */
    public ?float $page = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * Instantiates a new OutstandingConsumptionRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?bool $autoBillEnabled = null, ?string $customerType = null, ?bool $hasElectricityOutstanding = null, ?bool $hasGasOutstanding = null, ?bool $hasWaterOutstanding = null, ?int $lastUtilityInvoiceMinDaysAgo = null, ?float $limit = null, ?float $page = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null) {
        $this->autoBillEnabled = $autoBillEnabled;
        $this->customerType = $customerType;
        $this->hasElectricityOutstanding = $hasElectricityOutstanding;
        $this->hasGasOutstanding = $hasGasOutstanding;
        $this->hasWaterOutstanding = $hasWaterOutstanding;
        $this->lastUtilityInvoiceMinDaysAgo = $lastUtilityInvoiceMinDaysAgo;
        $this->limit = $limit;
        $this->page = $page;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
    }

}
