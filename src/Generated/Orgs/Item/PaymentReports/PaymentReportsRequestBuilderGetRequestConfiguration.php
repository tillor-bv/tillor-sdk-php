<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PaymentReportsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PaymentReportsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PaymentReportsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PaymentReportsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PaymentReportsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PaymentReportsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PaymentReportsRequestBuilderGetQueryParameters.
     * @param string|null $bankAccountTransactionId 
     * @param string|null $commentId 
     * @param string|null $createdAt 
     * @param string|null $displayId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasBankAccountTransactions 
     * @param bool|null $hasComments 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoBankAccountTransactions 
     * @param bool|null $hasNoComments 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoPayments 
     * @param bool|null $hasNoPrintQueueJobs 
     * @param bool|null $hasPayments 
     * @param bool|null $hasPrintQueueJobs 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $mollieSettlement 
     * @param string|null $mollieSettlementId 
     * @param int|null $page 
     * @param float|null $paymentCount 
     * @param string|null $paymentId 
     * @param string|null $printQueueJobId 
     * @param string|null $reportDate 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param float|null $totalAmount 
     * @param string|null $updatedAt 
     * @return PaymentReportsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $bankAccountTransactionId = null, ?string $commentId = null, ?string $createdAt = null, ?string $displayId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasBankAccountTransactions = null, ?bool $hasComments = null, ?bool $hasEventLogs = null, ?bool $hasNoBankAccountTransactions = null, ?bool $hasNoComments = null, ?bool $hasNoEventLogs = null, ?bool $hasNoPayments = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasPayments = null, ?bool $hasPrintQueueJobs = null, ?int $limit = null, ?string $metadata = null, ?string $mollieSettlement = null, ?string $mollieSettlementId = null, ?int $page = null, ?float $paymentCount = null, ?string $paymentId = null, ?string $printQueueJobId = null, ?string $reportDate = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?float $totalAmount = null, ?string $updatedAt = null): PaymentReportsRequestBuilderGetQueryParameters {
        return new PaymentReportsRequestBuilderGetQueryParameters($bankAccountTransactionId, $commentId, $createdAt, $displayId, $escapedInclude, $eventLogId, $hasBankAccountTransactions, $hasComments, $hasEventLogs, $hasNoBankAccountTransactions, $hasNoComments, $hasNoEventLogs, $hasNoPayments, $hasNoPrintQueueJobs, $hasPayments, $hasPrintQueueJobs, $limit, $metadata, $mollieSettlement, $mollieSettlementId, $page, $paymentCount, $paymentId, $printQueueJobId, $reportDate, $search, $sortBy, $sortDir, $status, $totalAmount, $updatedAt);
    }

}
