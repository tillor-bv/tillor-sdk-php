<?php

namespace Tillor\Generated\Orgs\Item\Attachments;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists the attachments the caller may read, with filtering, sorting, and pagination: inbox attachments need `inbox:read`, task attachments `tasks:read` and a visible task, comment attachments `comments:read`, meter reading pictures `meters:read`, event log attachments read access to the entry; an upload not linked to anything yet only its uploader.
*/
class AttachmentsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $createdById 
    */
    public ?string $createdById = null;
    
    /**
     * @var string|null $customFieldEntity 
    */
    public ?string $customFieldEntity = null;
    
    /**
     * @var string|null $customFieldPath 
    */
    public ?string $customFieldPath = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventLogId 
    */
    public ?string $eventLogId = null;
    
    /**
     * @var bool|null $hasComment 
    */
    public ?bool $hasComment = null;
    
    /**
     * @var bool|null $hasCreatedBy 
    */
    public ?bool $hasCreatedBy = null;
    
    /**
     * @var bool|null $hasEventLog 
    */
    public ?bool $hasEventLog = null;
    
    /**
     * @var bool|null $hasInboxMessage 
    */
    public ?bool $hasInboxMessage = null;
    
    /**
     * @var bool|null $hasMeterReading 
    */
    public ?bool $hasMeterReading = null;
    
    /**
     * @var bool|null $hasNoComment 
    */
    public ?bool $hasNoComment = null;
    
    /**
     * @var bool|null $hasNoCreatedBy 
    */
    public ?bool $hasNoCreatedBy = null;
    
    /**
     * @var bool|null $hasNoEventLog 
    */
    public ?bool $hasNoEventLog = null;
    
    /**
     * @var bool|null $hasNoInboxMessage 
    */
    public ?bool $hasNoInboxMessage = null;
    
    /**
     * @var bool|null $hasNoMeterReading 
    */
    public ?bool $hasNoMeterReading = null;
    
    /**
     * @var bool|null $hasNoTask 
    */
    public ?bool $hasNoTask = null;
    
    /**
     * @var bool|null $hasNoTillieKnowledgeSource 
    */
    public ?bool $hasNoTillieKnowledgeSource = null;
    
    /**
     * @var bool|null $hasTask 
    */
    public ?bool $hasTask = null;
    
    /**
     * @var bool|null $hasTillieKnowledgeSource 
    */
    public ?bool $hasTillieKnowledgeSource = null;
    
    /**
     * @var string|null $inboxMessageId 
    */
    public ?string $inboxMessageId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $meterReadingId 
    */
    public ?string $meterReadingId = null;
    
    /**
     * @var string|null $mimeType 
    */
    public ?string $mimeType = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $previewS3Key 
    */
    public ?string $previewS3Key = null;
    
    /**
     * @var string|null $s3Folder 
    */
    public ?string $s3Folder = null;
    
    /**
     * @var string|null $s3Key 
    */
    public ?string $s3Key = null;
    
    /**
     * @var float|null $size 
    */
    public ?float $size = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $storageType 
    */
    public ?string $storageType = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $tillieKnowledgeSourceId 
    */
    public ?string $tillieKnowledgeSourceId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new AttachmentsRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $commentId = null, ?string $createdAt = null, ?string $createdById = null, ?string $customFieldEntity = null, ?string $customFieldPath = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasComment = null, ?bool $hasCreatedBy = null, ?bool $hasEventLog = null, ?bool $hasInboxMessage = null, ?bool $hasMeterReading = null, ?bool $hasNoComment = null, ?bool $hasNoCreatedBy = null, ?bool $hasNoEventLog = null, ?bool $hasNoInboxMessage = null, ?bool $hasNoMeterReading = null, ?bool $hasNoTask = null, ?bool $hasNoTillieKnowledgeSource = null, ?bool $hasTask = null, ?bool $hasTillieKnowledgeSource = null, ?string $inboxMessageId = null, ?int $limit = null, ?string $meterReadingId = null, ?string $mimeType = null, ?int $page = null, ?string $previewS3Key = null, ?string $s3Folder = null, ?string $s3Key = null, ?float $size = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $storageType = null, ?string $taskId = null, ?string $tillieKnowledgeSourceId = null, ?string $updatedAt = null) {
        $this->commentId = $commentId;
        $this->createdAt = $createdAt;
        $this->createdById = $createdById;
        $this->customFieldEntity = $customFieldEntity;
        $this->customFieldPath = $customFieldPath;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasComment = $hasComment;
        $this->hasCreatedBy = $hasCreatedBy;
        $this->hasEventLog = $hasEventLog;
        $this->hasInboxMessage = $hasInboxMessage;
        $this->hasMeterReading = $hasMeterReading;
        $this->hasNoComment = $hasNoComment;
        $this->hasNoCreatedBy = $hasNoCreatedBy;
        $this->hasNoEventLog = $hasNoEventLog;
        $this->hasNoInboxMessage = $hasNoInboxMessage;
        $this->hasNoMeterReading = $hasNoMeterReading;
        $this->hasNoTask = $hasNoTask;
        $this->hasNoTillieKnowledgeSource = $hasNoTillieKnowledgeSource;
        $this->hasTask = $hasTask;
        $this->hasTillieKnowledgeSource = $hasTillieKnowledgeSource;
        $this->inboxMessageId = $inboxMessageId;
        $this->limit = $limit;
        $this->meterReadingId = $meterReadingId;
        $this->mimeType = $mimeType;
        $this->page = $page;
        $this->previewS3Key = $previewS3Key;
        $this->s3Folder = $s3Folder;
        $this->s3Key = $s3Key;
        $this->size = $size;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->storageType = $storageType;
        $this->taskId = $taskId;
        $this->tillieKnowledgeSourceId = $tillieKnowledgeSourceId;
        $this->updatedAt = $updatedAt;
    }

}
