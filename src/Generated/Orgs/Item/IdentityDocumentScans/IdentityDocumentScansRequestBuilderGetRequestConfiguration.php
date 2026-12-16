<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class IdentityDocumentScansRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var IdentityDocumentScansRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?IdentityDocumentScansRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new IdentityDocumentScansRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param IdentityDocumentScansRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?IdentityDocumentScansRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new IdentityDocumentScansRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param string|null $contactId 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $documentKind 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param float|null $fileCount 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasContact 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasMatchingCustomer 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoContact 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoMatchingCustomer 
     * @param bool|null $hasNoPrintQueueJobs 
     * @param bool|null $hasPrintQueueJobs 
     * @param int|null $limit 
     * @param bool|null $matchingByPersonalNumber 
     * @param string|null $matchingCustomerId 
     * @param int|null $page 
     * @param string|null $printQueueJobId 
     * @param string|null $provider 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @return IdentityDocumentScansRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $contactId = null, ?string $createdAt = null, ?string $customerId = null, ?string $documentKind = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?float $fileCount = null, ?bool $hasAuditLogs = null, ?bool $hasContact = null, ?bool $hasCustomer = null, ?bool $hasEventLogs = null, ?bool $hasMatchingCustomer = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoContact = null, ?bool $hasNoCustomer = null, ?bool $hasNoEventLogs = null, ?bool $hasNoMatchingCustomer = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasPrintQueueJobs = null, ?int $limit = null, ?bool $matchingByPersonalNumber = null, ?string $matchingCustomerId = null, ?int $page = null, ?string $printQueueJobId = null, ?string $provider = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null): IdentityDocumentScansRequestBuilderGetQueryParameters {
        return new IdentityDocumentScansRequestBuilderGetQueryParameters($auditLogId, $contactId, $createdAt, $customerId, $documentKind, $escapedInclude, $eventLogId, $fileCount, $hasAuditLogs, $hasContact, $hasCustomer, $hasEventLogs, $hasMatchingCustomer, $hasNoAuditLogs, $hasNoContact, $hasNoCustomer, $hasNoEventLogs, $hasNoMatchingCustomer, $hasNoPrintQueueJobs, $hasPrintQueueJobs, $limit, $matchingByPersonalNumber, $matchingCustomerId, $page, $printQueueJobId, $provider, $sortBy, $sortDir);
    }

}
