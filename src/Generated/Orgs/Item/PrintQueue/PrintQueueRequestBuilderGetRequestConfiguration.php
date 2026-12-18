<?php

namespace Tillor\Generated\Orgs\Item\PrintQueue;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PrintQueueRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PrintQueueRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PrintQueueRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PrintQueueRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PrintQueueRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PrintQueueRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PrintQueueRequestBuilderGetQueryParameters.
     * @param string|null $accessMethodId 
     * @param float|null $attemptCount 
     * @param string|null $claimedAt 
     * @param string|null $createdAt 
     * @param float|null $dispatchRevision 
     * @param string|null $documentId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $finishedAt 
     * @param bool|null $hasAccessMethod 
     * @param bool|null $hasDocument 
     * @param bool|null $hasIdentityDocumentScan 
     * @param bool|null $hasInvoice 
     * @param bool|null $hasNoAccessMethod 
     * @param bool|null $hasNoDocument 
     * @param bool|null $hasNoIdentityDocumentScan 
     * @param bool|null $hasNoInvoice 
     * @param bool|null $hasNoPaymentReport 
     * @param bool|null $hasNoTask 
     * @param bool|null $hasPaymentReport 
     * @param bool|null $hasTask 
     * @param string|null $identityDocumentScanId 
     * @param string|null $invoiceId 
     * @param string|null $lastError 
     * @param int|null $limit 
     * @param bool|null $outcomeUncertain 
     * @param int|null $page 
     * @param string|null $paymentReportId 
     * @param string|null $pdfUrl 
     * @param string|null $referenceId 
     * @param string|null $scheduledAt 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $taskId 
     * @param string|null $type 
     * @param string|null $updatedAt 
     * @return PrintQueueRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $accessMethodId = null, ?float $attemptCount = null, ?string $claimedAt = null, ?string $createdAt = null, ?float $dispatchRevision = null, ?string $documentId = null, ?array $escapedInclude = null, ?string $finishedAt = null, ?bool $hasAccessMethod = null, ?bool $hasDocument = null, ?bool $hasIdentityDocumentScan = null, ?bool $hasInvoice = null, ?bool $hasNoAccessMethod = null, ?bool $hasNoDocument = null, ?bool $hasNoIdentityDocumentScan = null, ?bool $hasNoInvoice = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoTask = null, ?bool $hasPaymentReport = null, ?bool $hasTask = null, ?string $identityDocumentScanId = null, ?string $invoiceId = null, ?string $lastError = null, ?int $limit = null, ?bool $outcomeUncertain = null, ?int $page = null, ?string $paymentReportId = null, ?string $pdfUrl = null, ?string $referenceId = null, ?string $scheduledAt = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $taskId = null, ?string $type = null, ?string $updatedAt = null): PrintQueueRequestBuilderGetQueryParameters {
        return new PrintQueueRequestBuilderGetQueryParameters($accessMethodId, $attemptCount, $claimedAt, $createdAt, $dispatchRevision, $documentId, $escapedInclude, $finishedAt, $hasAccessMethod, $hasDocument, $hasIdentityDocumentScan, $hasInvoice, $hasNoAccessMethod, $hasNoDocument, $hasNoIdentityDocumentScan, $hasNoInvoice, $hasNoPaymentReport, $hasNoTask, $hasPaymentReport, $hasTask, $identityDocumentScanId, $invoiceId, $lastError, $limit, $outcomeUncertain, $page, $paymentReportId, $pdfUrl, $referenceId, $scheduledAt, $sortBy, $sortDir, $status, $taskId, $type, $updatedAt);
    }

}
