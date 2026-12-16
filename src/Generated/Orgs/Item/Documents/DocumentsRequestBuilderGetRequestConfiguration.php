<?php

namespace Tillor\Generated\Orgs\Item\Documents;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class DocumentsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var DocumentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?DocumentsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new DocumentsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param DocumentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?DocumentsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new DocumentsRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param string|null $contentType 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $customFields 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $etag 
     * @param string|null $eventLogId 
     * @param string|null $extension 
     * @param string|null $externalId 
     * @param string|null $filename 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoPrintQueueJobs 
     * @param bool|null $hasNoSignatureRequestSources 
     * @param bool|null $hasPrintQueueJobs 
     * @param bool|null $hasSignatureRequestSources 
     * @param string|null $key 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $previewKey 
     * @param string|null $printQueueJobId 
     * @param string|null $sha256 
     * @param string|null $signatureRequestSourceId 
     * @param string|null $size 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $source 
     * @param string|null $status 
     * @param string|null $storageClass 
     * @param string|null $updatedAt 
     * @param string|null $userMetadata 
     * @param string|null $versionId 
     * @return DocumentsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $contentType = null, ?string $createdAt = null, ?string $customerId = null, ?string $customFields = null, ?array $escapedInclude = null, ?string $etag = null, ?string $eventLogId = null, ?string $extension = null, ?string $externalId = null, ?string $filename = null, ?bool $hasAuditLogs = null, ?bool $hasCustomer = null, ?bool $hasEventLogs = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoCustomer = null, ?bool $hasNoEventLogs = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasNoSignatureRequestSources = null, ?bool $hasPrintQueueJobs = null, ?bool $hasSignatureRequestSources = null, ?string $key = null, ?int $limit = null, ?string $metadata = null, ?string $name = null, ?int $page = null, ?string $previewKey = null, ?string $printQueueJobId = null, ?string $sha256 = null, ?string $signatureRequestSourceId = null, ?string $size = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $status = null, ?string $storageClass = null, ?string $updatedAt = null, ?string $userMetadata = null, ?string $versionId = null): DocumentsRequestBuilderGetQueryParameters {
        return new DocumentsRequestBuilderGetQueryParameters($auditLogId, $contentType, $createdAt, $customerId, $customFields, $escapedInclude, $etag, $eventLogId, $extension, $externalId, $filename, $hasAuditLogs, $hasCustomer, $hasEventLogs, $hasNoAuditLogs, $hasNoCustomer, $hasNoEventLogs, $hasNoPrintQueueJobs, $hasNoSignatureRequestSources, $hasPrintQueueJobs, $hasSignatureRequestSources, $key, $limit, $metadata, $name, $page, $previewKey, $printQueueJobId, $sha256, $signatureRequestSourceId, $size, $sortBy, $sortDir, $source, $status, $storageClass, $updatedAt, $userMetadata, $versionId);
    }

}
