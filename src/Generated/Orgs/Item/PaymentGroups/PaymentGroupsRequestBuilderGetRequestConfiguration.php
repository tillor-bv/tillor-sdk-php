<?php

namespace Tillor\Generated\Orgs\Item\PaymentGroups;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PaymentGroupsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PaymentGroupsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PaymentGroupsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PaymentGroupsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PaymentGroupsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PaymentGroupsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PaymentGroupsRequestBuilderGetQueryParameters.
     * @param string|null $assignedAt 
     * @param string|null $auditLogId 
     * @param string|null $createdAt 
     * @param string|null $description 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasInvoice 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoInvoice 
     * @param bool|null $hasNoPayments 
     * @param bool|null $hasPayments 
     * @param string|null $invoiceId 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $paymentId 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $status 
     * @param string|null $updatedAt 
     * @param bool|null $withStats 
     * @return PaymentGroupsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $assignedAt = null, ?string $auditLogId = null, ?string $createdAt = null, ?string $description = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasInvoice = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInvoice = null, ?bool $hasNoPayments = null, ?bool $hasPayments = null, ?string $invoiceId = null, ?int $limit = null, ?string $metadata = null, ?string $name = null, ?int $page = null, ?string $paymentId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $status = null, ?string $updatedAt = null, ?bool $withStats = null): PaymentGroupsRequestBuilderGetQueryParameters {
        return new PaymentGroupsRequestBuilderGetQueryParameters($assignedAt, $auditLogId, $createdAt, $description, $escapedInclude, $eventLogId, $hasAuditLogs, $hasEventLogs, $hasInvoice, $hasNoAuditLogs, $hasNoEventLogs, $hasNoInvoice, $hasNoPayments, $hasPayments, $invoiceId, $limit, $metadata, $name, $page, $paymentId, $search, $sortBy, $sortDir, $status, $updatedAt, $withStats);
    }

}
