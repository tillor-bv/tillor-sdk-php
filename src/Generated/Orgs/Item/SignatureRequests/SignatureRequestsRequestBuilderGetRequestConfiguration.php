<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class SignatureRequestsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var SignatureRequestsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?SignatureRequestsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new SignatureRequestsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param SignatureRequestsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?SignatureRequestsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new SignatureRequestsRequestBuilderGetQueryParameters.
     * @param string|null $auditLogId 
     * @param string|null $completedAt 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param string|null $customerId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $expiresAt 
     * @param string|null $fieldId 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasFields 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoFields 
     * @param bool|null $hasNoSignedDocument 
     * @param bool|null $hasNoSigners 
     * @param bool|null $hasSignedDocument 
     * @param bool|null $hasSigners 
     * @param int|null $limit 
     * @param string|null $message 
     * @param int|null $page 
     * @param float|null $pageCount 
     * @param float|null $reminderAfterDays 
     * @param string|null $sealFingerprint 
     * @param string|null $search 
     * @param string|null $sentAt 
     * @param string|null $signedDocumentId 
     * @param string|null $signedSha256 
     * @param string|null $signerId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $sourceDocumentId 
     * @param string|null $sourceKey 
     * @param string|null $sourceSha256 
     * @param string|null $stampedSha256 
     * @param string|null $status 
     * @param string|null $timestampAuthority 
     * @param string|null $timestampedAt 
     * @param string|null $title 
     * @param string|null $updatedAt 
     * @return SignatureRequestsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $auditLogId = null, ?string $completedAt = null, ?string $createdAt = null, ?string $createdById = null, ?string $customerId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $expiresAt = null, ?string $fieldId = null, ?bool $hasAuditLogs = null, ?bool $hasEventLogs = null, ?bool $hasFields = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoEventLogs = null, ?bool $hasNoFields = null, ?bool $hasNoSignedDocument = null, ?bool $hasNoSigners = null, ?bool $hasSignedDocument = null, ?bool $hasSigners = null, ?int $limit = null, ?string $message = null, ?int $page = null, ?float $pageCount = null, ?float $reminderAfterDays = null, ?string $sealFingerprint = null, ?string $search = null, ?string $sentAt = null, ?string $signedDocumentId = null, ?string $signedSha256 = null, ?string $signerId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $sourceDocumentId = null, ?string $sourceKey = null, ?string $sourceSha256 = null, ?string $stampedSha256 = null, ?string $status = null, ?string $timestampAuthority = null, ?string $timestampedAt = null, ?string $title = null, ?string $updatedAt = null): SignatureRequestsRequestBuilderGetQueryParameters {
        return new SignatureRequestsRequestBuilderGetQueryParameters($auditLogId, $completedAt, $createdAt, $createdById, $customerId, $escapedInclude, $eventLogId, $expiresAt, $fieldId, $hasAuditLogs, $hasEventLogs, $hasFields, $hasNoAuditLogs, $hasNoEventLogs, $hasNoFields, $hasNoSignedDocument, $hasNoSigners, $hasSignedDocument, $hasSigners, $limit, $message, $page, $pageCount, $reminderAfterDays, $sealFingerprint, $search, $sentAt, $signedDocumentId, $signedSha256, $signerId, $sortBy, $sortDir, $sourceDocumentId, $sourceKey, $sourceSha256, $stampedSha256, $status, $timestampAuthority, $timestampedAt, $title, $updatedAt);
    }

}
