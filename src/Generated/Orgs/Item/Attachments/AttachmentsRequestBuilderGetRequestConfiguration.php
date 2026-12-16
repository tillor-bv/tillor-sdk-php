<?php

namespace Tillor\Generated\Orgs\Item\Attachments;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class AttachmentsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var AttachmentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?AttachmentsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new AttachmentsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param AttachmentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?AttachmentsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new AttachmentsRequestBuilderGetQueryParameters.
     * @param string|null $commentId 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param string|null $customFieldEntity 
     * @param string|null $customFieldPath 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasComment 
     * @param bool|null $hasCreatedBy 
     * @param bool|null $hasEventLog 
     * @param bool|null $hasInboxMessage 
     * @param bool|null $hasMeterReading 
     * @param bool|null $hasNoComment 
     * @param bool|null $hasNoCreatedBy 
     * @param bool|null $hasNoEventLog 
     * @param bool|null $hasNoInboxMessage 
     * @param bool|null $hasNoMeterReading 
     * @param bool|null $hasNoTask 
     * @param bool|null $hasNoTillieKnowledgeSource 
     * @param bool|null $hasTask 
     * @param bool|null $hasTillieKnowledgeSource 
     * @param string|null $inboxMessageId 
     * @param int|null $limit 
     * @param string|null $meterReadingId 
     * @param string|null $mimeType 
     * @param int|null $page 
     * @param string|null $previewS3Key 
     * @param string|null $s3Folder 
     * @param string|null $s3Key 
     * @param float|null $size 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $storageType 
     * @param string|null $taskId 
     * @param string|null $tillieKnowledgeSourceId 
     * @param string|null $updatedAt 
     * @return AttachmentsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $commentId = null, ?string $createdAt = null, ?string $createdById = null, ?string $customFieldEntity = null, ?string $customFieldPath = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasComment = null, ?bool $hasCreatedBy = null, ?bool $hasEventLog = null, ?bool $hasInboxMessage = null, ?bool $hasMeterReading = null, ?bool $hasNoComment = null, ?bool $hasNoCreatedBy = null, ?bool $hasNoEventLog = null, ?bool $hasNoInboxMessage = null, ?bool $hasNoMeterReading = null, ?bool $hasNoTask = null, ?bool $hasNoTillieKnowledgeSource = null, ?bool $hasTask = null, ?bool $hasTillieKnowledgeSource = null, ?string $inboxMessageId = null, ?int $limit = null, ?string $meterReadingId = null, ?string $mimeType = null, ?int $page = null, ?string $previewS3Key = null, ?string $s3Folder = null, ?string $s3Key = null, ?float $size = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $storageType = null, ?string $taskId = null, ?string $tillieKnowledgeSourceId = null, ?string $updatedAt = null): AttachmentsRequestBuilderGetQueryParameters {
        return new AttachmentsRequestBuilderGetQueryParameters($commentId, $createdAt, $createdById, $customFieldEntity, $customFieldPath, $escapedInclude, $eventLogId, $hasComment, $hasCreatedBy, $hasEventLog, $hasInboxMessage, $hasMeterReading, $hasNoComment, $hasNoCreatedBy, $hasNoEventLog, $hasNoInboxMessage, $hasNoMeterReading, $hasNoTask, $hasNoTillieKnowledgeSource, $hasTask, $hasTillieKnowledgeSource, $inboxMessageId, $limit, $meterReadingId, $mimeType, $page, $previewS3Key, $s3Folder, $s3Key, $size, $sortBy, $sortDir, $storageType, $taskId, $tillieKnowledgeSourceId, $updatedAt);
    }

}
