<?php

namespace Tillor\Generated\Orgs\Item\BankTransactions;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class BankTransactionsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var BankTransactionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?BankTransactionsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new BankTransactionsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param BankTransactionsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?BankTransactionsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new BankTransactionsRequestBuilderGetQueryParameters.
     * @param string|null $accountId 
     * @param float|null $amount 
     * @param string|null $createdAt 
     * @param string|null $creditorId 
     * @param string|null $currency 
     * @param string|null $endToEndId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $executionDate 
     * @param string|null $externalId 
     * @param float|null $fee 
     * @param bool|null $hasNoPayment 
     * @param bool|null $hasNoPaymentReport 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasPayment 
     * @param bool|null $hasPaymentReport 
     * @param bool|null $hasTasks 
     * @param int|null $limit 
     * @param string|null $mandateId 
     * @param int|null $page 
     * @param string|null $paymentId 
     * @param string|null $paymentReportId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $taskId 
     * @param string|null $updatedAt 
     * @param string|null $valueDate 
     * @return BankTransactionsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accountId = null, ?float $amount = null, ?string $createdAt = null, ?string $creditorId = null, ?string $currency = null, ?string $endToEndId = null, ?array $escapedInclude = null, ?string $executionDate = null, ?string $externalId = null, ?float $fee = null, ?bool $hasNoPayment = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoTasks = null, ?bool $hasPayment = null, ?bool $hasPaymentReport = null, ?bool $hasTasks = null, ?int $limit = null, ?string $mandateId = null, ?int $page = null, ?string $paymentId = null, ?string $paymentReportId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $taskId = null, ?string $updatedAt = null, ?string $valueDate = null): BankTransactionsRequestBuilderGetQueryParameters {
        return new BankTransactionsRequestBuilderGetQueryParameters($accountId, $amount, $createdAt, $creditorId, $currency, $endToEndId, $escapedInclude, $executionDate, $externalId, $fee, $hasNoPayment, $hasNoPaymentReport, $hasNoTasks, $hasPayment, $hasPaymentReport, $hasTasks, $limit, $mandateId, $page, $paymentId, $paymentReportId, $sortBy, $sortDir, $taskId, $updatedAt, $valueDate);
    }

}
