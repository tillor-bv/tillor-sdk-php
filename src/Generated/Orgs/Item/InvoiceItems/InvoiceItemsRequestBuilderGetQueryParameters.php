<?php

namespace Tillor\Generated\Orgs\Item\InvoiceItems;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists invoice line items with pagination, sorting, and filters. Optional `search` matches line description, invoice display id, product name, and numeric quantity or amounts. Default sort follows display sequence.
*/
class InvoiceItemsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $actionId 
    */
    public ?string $actionId = null;
    
    /**
     * @var float|null $amountPerUnit 
    */
    public ?float $amountPerUnit = null;
    
    /**
     * @var float|null $amountPerUnitWithTax 
    */
    public ?float $amountPerUnitWithTax = null;
    
    /**
     * @var float|null $amountSubtotal 
    */
    public ?float $amountSubtotal = null;
    
    /**
     * @var float|null $amountTax 
    */
    public ?float $amountTax = null;
    
    /**
     * @var float|null $amountTotal 
    */
    public ?float $amountTotal = null;
    
    /**
     * @var string|null $childLineId 
    */
    public ?string $childLineId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $description 
    */
    public ?string $description = null;
    
    /**
     * @var float|null $displaySequence 
    */
    public ?float $displaySequence = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var bool|null $hasActions 
    */
    public ?bool $hasActions = null;
    
    /**
     * @var bool|null $hasChildLines 
    */
    public ?bool $hasChildLines = null;
    
    /**
     * @var bool|null $hasNoActions 
    */
    public ?bool $hasNoActions = null;
    
    /**
     * @var bool|null $hasNoChildLines 
    */
    public ?bool $hasNoChildLines = null;
    
    /**
     * @var bool|null $hasNoProduct 
    */
    public ?bool $hasNoProduct = null;
    
    /**
     * @var bool|null $hasNoReservation 
    */
    public ?bool $hasNoReservation = null;
    
    /**
     * @var bool|null $hasProduct 
    */
    public ?bool $hasProduct = null;
    
    /**
     * @var bool|null $hasReservation 
    */
    public ?bool $hasReservation = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var float|null $ledger 
    */
    public ?float $ledger = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $parentItemId 
    */
    public ?string $parentItemId = null;
    
    /**
     * @var string|null $productId 
    */
    public ?string $productId = null;
    
    /**
     * @var float|null $quantity 
    */
    public ?float $quantity = null;
    
    /**
     * @var string|null $quoteLineKey 
    */
    public ?string $quoteLineKey = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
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
     * @var string|null $style 
    */
    public ?string $style = null;
    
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
     * Instantiates a new InvoiceItemsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $actionId 
     * @param float|null $amountPerUnit 
     * @param float|null $amountPerUnitWithTax 
     * @param float|null $amountSubtotal 
     * @param float|null $amountTax 
     * @param float|null $amountTotal 
     * @param string|null $childLineId 
     * @param string|null $createdAt 
     * @param string|null $description 
     * @param float|null $displaySequence 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param bool|null $hasActions 
     * @param bool|null $hasChildLines 
     * @param bool|null $hasNoActions 
     * @param bool|null $hasNoChildLines 
     * @param bool|null $hasNoProduct 
     * @param bool|null $hasNoReservation 
     * @param bool|null $hasProduct 
     * @param bool|null $hasReservation 
     * @param string|null $invoiceId 
     * @param float|null $ledger 
     * @param int|null $limit 
     * @param int|null $page 
     * @param string|null $parentItemId 
     * @param string|null $productId 
     * @param float|null $quantity 
     * @param string|null $quoteLineKey 
     * @param string|null $reservationId 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $style 
     * @param float|null $taxPercentage 
     * @param string|null $taxRegime 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $actionId = null, ?float $amountPerUnit = null, ?float $amountPerUnitWithTax = null, ?float $amountSubtotal = null, ?float $amountTax = null, ?float $amountTotal = null, ?string $childLineId = null, ?string $createdAt = null, ?string $description = null, ?float $displaySequence = null, ?array $escapedInclude = null, ?bool $hasActions = null, ?bool $hasChildLines = null, ?bool $hasNoActions = null, ?bool $hasNoChildLines = null, ?bool $hasNoProduct = null, ?bool $hasNoReservation = null, ?bool $hasProduct = null, ?bool $hasReservation = null, ?string $invoiceId = null, ?float $ledger = null, ?int $limit = null, ?int $page = null, ?string $parentItemId = null, ?string $productId = null, ?float $quantity = null, ?string $quoteLineKey = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $style = null, ?float $taxPercentage = null, ?string $taxRegime = null, ?string $updatedAt = null) {
        $this->actionId = $actionId;
        $this->amountPerUnit = $amountPerUnit;
        $this->amountPerUnitWithTax = $amountPerUnitWithTax;
        $this->amountSubtotal = $amountSubtotal;
        $this->amountTax = $amountTax;
        $this->amountTotal = $amountTotal;
        $this->childLineId = $childLineId;
        $this->createdAt = $createdAt;
        $this->description = $description;
        $this->displaySequence = $displaySequence;
        $this->escapedInclude = $escapedInclude?? [];
        $this->hasActions = $hasActions;
        $this->hasChildLines = $hasChildLines;
        $this->hasNoActions = $hasNoActions;
        $this->hasNoChildLines = $hasNoChildLines;
        $this->hasNoProduct = $hasNoProduct;
        $this->hasNoReservation = $hasNoReservation;
        $this->hasProduct = $hasProduct;
        $this->hasReservation = $hasReservation;
        $this->invoiceId = $invoiceId;
        $this->ledger = $ledger;
        $this->limit = $limit;
        $this->page = $page;
        $this->parentItemId = $parentItemId;
        $this->productId = $productId;
        $this->quantity = $quantity;
        $this->quoteLineKey = $quoteLineKey;
        $this->reservationId = $reservationId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->style = $style;
        $this->taxPercentage = $taxPercentage;
        $this->taxRegime = $taxRegime;
        $this->updatedAt = $updatedAt;
    }

}
