<?php

namespace Tillor\Generated\Orgs\Item\InvoiceItems;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class InvoiceItemsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var InvoiceItemsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?InvoiceItemsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new InvoiceItemsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param InvoiceItemsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?InvoiceItemsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new InvoiceItemsRequestBuilderGetQueryParameters.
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
     * @return InvoiceItemsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $actionId = null, ?float $amountPerUnit = null, ?float $amountPerUnitWithTax = null, ?float $amountSubtotal = null, ?float $amountTax = null, ?float $amountTotal = null, ?string $childLineId = null, ?string $createdAt = null, ?string $description = null, ?float $displaySequence = null, ?array $escapedInclude = null, ?bool $hasActions = null, ?bool $hasChildLines = null, ?bool $hasNoActions = null, ?bool $hasNoChildLines = null, ?bool $hasNoProduct = null, ?bool $hasNoReservation = null, ?bool $hasProduct = null, ?bool $hasReservation = null, ?string $invoiceId = null, ?float $ledger = null, ?int $limit = null, ?int $page = null, ?string $parentItemId = null, ?string $productId = null, ?float $quantity = null, ?string $quoteLineKey = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $style = null, ?float $taxPercentage = null, ?string $taxRegime = null, ?string $updatedAt = null): InvoiceItemsRequestBuilderGetQueryParameters {
        return new InvoiceItemsRequestBuilderGetQueryParameters($actionId, $amountPerUnit, $amountPerUnitWithTax, $amountSubtotal, $amountTax, $amountTotal, $childLineId, $createdAt, $description, $displaySequence, $escapedInclude, $hasActions, $hasChildLines, $hasNoActions, $hasNoChildLines, $hasNoProduct, $hasNoReservation, $hasProduct, $hasReservation, $invoiceId, $ledger, $limit, $page, $parentItemId, $productId, $quantity, $quoteLineKey, $reservationId, $search, $sortBy, $sortDir, $style, $taxPercentage, $taxRegime, $updatedAt);
    }

}
