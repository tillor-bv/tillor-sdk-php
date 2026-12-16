<?php

namespace Tillor\Generated\Orgs\Item\Comments\Tree;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists comments as a tree structure with nested replies. Filter by customerId, invoiceId, terrainId, etc.
*/
class TreeRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $attachmentId 
    */
    public ?string $attachmentId = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $content 
    */
    public ?string $content = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $createdById 
    */
    public ?string $createdById = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $emailReplyTokenId 
    */
    public ?string $emailReplyTokenId = null;
    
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
     * @var bool|null $hasAttachments 
    */
    public ?bool $hasAttachments = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasCreatedBy 
    */
    public ?bool $hasCreatedBy = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasEmailReplyTokens 
    */
    public ?bool $hasEmailReplyTokens = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasInvoice 
    */
    public ?bool $hasInvoice = null;
    
    /**
     * @var bool|null $hasMentionedUsers 
    */
    public ?bool $hasMentionedUsers = null;
    
    /**
     * @var bool|null $hasMeter 
    */
    public ?bool $hasMeter = null;
    
    /**
     * @var bool|null $hasNoAttachments 
    */
    public ?bool $hasNoAttachments = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoCreatedBy 
    */
    public ?bool $hasNoCreatedBy = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoEmailReplyTokens 
    */
    public ?bool $hasNoEmailReplyTokens = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoInvoice 
    */
    public ?bool $hasNoInvoice = null;
    
    /**
     * @var bool|null $hasNoMentionedUsers 
    */
    public ?bool $hasNoMentionedUsers = null;
    
    /**
     * @var bool|null $hasNoMeter 
    */
    public ?bool $hasNoMeter = null;
    
    /**
     * @var bool|null $hasNoParent 
    */
    public ?bool $hasNoParent = null;
    
    /**
     * @var bool|null $hasNoPayment 
    */
    public ?bool $hasNoPayment = null;
    
    /**
     * @var bool|null $hasNoPaymentReport 
    */
    public ?bool $hasNoPaymentReport = null;
    
    /**
     * @var bool|null $hasNoReplies 
    */
    public ?bool $hasNoReplies = null;
    
    /**
     * @var bool|null $hasNoReservation 
    */
    public ?bool $hasNoReservation = null;
    
    /**
     * @var bool|null $hasNoResolvedBy 
    */
    public ?bool $hasNoResolvedBy = null;
    
    /**
     * @var bool|null $hasNoTask 
    */
    public ?bool $hasNoTask = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasNoTerrain 
    */
    public ?bool $hasNoTerrain = null;
    
    /**
     * @var bool|null $hasParent 
    */
    public ?bool $hasParent = null;
    
    /**
     * @var bool|null $hasPayment 
    */
    public ?bool $hasPayment = null;
    
    /**
     * @var bool|null $hasPaymentReport 
    */
    public ?bool $hasPaymentReport = null;
    
    /**
     * @var bool|null $hasReplies 
    */
    public ?bool $hasReplies = null;
    
    /**
     * @var bool|null $hasReservation 
    */
    public ?bool $hasReservation = null;
    
    /**
     * @var bool|null $hasResolvedBy 
    */
    public ?bool $hasResolvedBy = null;
    
    /**
     * @var bool|null $hasTask 
    */
    public ?bool $hasTask = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var bool|null $hasTerrain 
    */
    public ?bool $hasTerrain = null;
    
    /**
     * @var string|null $inboundEmailId 
    */
    public ?string $inboundEmailId = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $mentionedUserId 
    */
    public ?string $mentionedUserId = null;
    
    /**
     * @var string|null $meterId 
    */
    public ?string $meterId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $parentId 
    */
    public ?string $parentId = null;
    
    /**
     * @var string|null $paymentId 
    */
    public ?string $paymentId = null;
    
    /**
     * @var string|null $paymentReportId 
    */
    public ?string $paymentReportId = null;
    
    /**
     * @var bool|null $pinned 
    */
    public ?bool $pinned = null;
    
    /**
     * @var string|null $replyId 
    */
    public ?string $replyId = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
    /**
     * @var string|null $resolvedAt 
    */
    public ?string $resolvedAt = null;
    
    /**
     * @var string|null $resolvedById 
    */
    public ?string $resolvedById = null;
    
    /**
     * @var string|null $sanitizedContent 
    */
    public ?string $sanitizedContent = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $style 
    */
    public ?string $style = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new TreeRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $attachmentId 
     * @param string|null $auditLogId 
     * @param string|null $content 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param string|null $customerId 
     * @param string|null $emailReplyTokenId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param bool|null $hasAttachments 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasCreatedBy 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasEmailReplyTokens 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasInvoice 
     * @param bool|null $hasMentionedUsers 
     * @param bool|null $hasMeter 
     * @param bool|null $hasNoAttachments 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoCreatedBy 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoEmailReplyTokens 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoInvoice 
     * @param bool|null $hasNoMentionedUsers 
     * @param bool|null $hasNoMeter 
     * @param bool|null $hasNoParent 
     * @param bool|null $hasNoPayment 
     * @param bool|null $hasNoPaymentReport 
     * @param bool|null $hasNoReplies 
     * @param bool|null $hasNoReservation 
     * @param bool|null $hasNoResolvedBy 
     * @param bool|null $hasNoTask 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasNoTerrain 
     * @param bool|null $hasParent 
     * @param bool|null $hasPayment 
     * @param bool|null $hasPaymentReport 
     * @param bool|null $hasReplies 
     * @param bool|null $hasReservation 
     * @param bool|null $hasResolvedBy 
     * @param bool|null $hasTask 
     * @param bool|null $hasTasks 
     * @param bool|null $hasTerrain 
     * @param string|null $inboundEmailId 
     * @param string|null $invoiceId 
     * @param int|null $limit 
     * @param string|null $mentionedUserId 
     * @param string|null $meterId 
     * @param int|null $page 
     * @param string|null $parentId 
     * @param string|null $paymentId 
     * @param string|null $paymentReportId 
     * @param bool|null $pinned 
     * @param string|null $replyId 
     * @param string|null $reservationId 
     * @param string|null $resolvedAt 
     * @param string|null $resolvedById 
     * @param string|null $sanitizedContent 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $style 
     * @param string|null $taskId 
     * @param string|null $terrainId 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $attachmentId = null, ?string $auditLogId = null, ?string $content = null, ?string $createdAt = null, ?string $createdById = null, ?string $customerId = null, ?string $emailReplyTokenId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAttachments = null, ?bool $hasAuditLogs = null, ?bool $hasCreatedBy = null, ?bool $hasCustomer = null, ?bool $hasEmailReplyTokens = null, ?bool $hasEventLogs = null, ?bool $hasInvoice = null, ?bool $hasMentionedUsers = null, ?bool $hasMeter = null, ?bool $hasNoAttachments = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoCreatedBy = null, ?bool $hasNoCustomer = null, ?bool $hasNoEmailReplyTokens = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInvoice = null, ?bool $hasNoMentionedUsers = null, ?bool $hasNoMeter = null, ?bool $hasNoParent = null, ?bool $hasNoPayment = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoReplies = null, ?bool $hasNoReservation = null, ?bool $hasNoResolvedBy = null, ?bool $hasNoTask = null, ?bool $hasNoTasks = null, ?bool $hasNoTerrain = null, ?bool $hasParent = null, ?bool $hasPayment = null, ?bool $hasPaymentReport = null, ?bool $hasReplies = null, ?bool $hasReservation = null, ?bool $hasResolvedBy = null, ?bool $hasTask = null, ?bool $hasTasks = null, ?bool $hasTerrain = null, ?string $inboundEmailId = null, ?string $invoiceId = null, ?int $limit = null, ?string $mentionedUserId = null, ?string $meterId = null, ?int $page = null, ?string $parentId = null, ?string $paymentId = null, ?string $paymentReportId = null, ?bool $pinned = null, ?string $replyId = null, ?string $reservationId = null, ?string $resolvedAt = null, ?string $resolvedById = null, ?string $sanitizedContent = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $style = null, ?string $taskId = null, ?string $terrainId = null, ?string $updatedAt = null) {
        $this->attachmentId = $attachmentId;
        $this->auditLogId = $auditLogId;
        $this->content = $content;
        $this->createdAt = $createdAt;
        $this->createdById = $createdById;
        $this->customerId = $customerId;
        $this->emailReplyTokenId = $emailReplyTokenId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->hasAttachments = $hasAttachments;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasCreatedBy = $hasCreatedBy;
        $this->hasCustomer = $hasCustomer;
        $this->hasEmailReplyTokens = $hasEmailReplyTokens;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasInvoice = $hasInvoice;
        $this->hasMentionedUsers = $hasMentionedUsers;
        $this->hasMeter = $hasMeter;
        $this->hasNoAttachments = $hasNoAttachments;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoCreatedBy = $hasNoCreatedBy;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoEmailReplyTokens = $hasNoEmailReplyTokens;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoInvoice = $hasNoInvoice;
        $this->hasNoMentionedUsers = $hasNoMentionedUsers;
        $this->hasNoMeter = $hasNoMeter;
        $this->hasNoParent = $hasNoParent;
        $this->hasNoPayment = $hasNoPayment;
        $this->hasNoPaymentReport = $hasNoPaymentReport;
        $this->hasNoReplies = $hasNoReplies;
        $this->hasNoReservation = $hasNoReservation;
        $this->hasNoResolvedBy = $hasNoResolvedBy;
        $this->hasNoTask = $hasNoTask;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasNoTerrain = $hasNoTerrain;
        $this->hasParent = $hasParent;
        $this->hasPayment = $hasPayment;
        $this->hasPaymentReport = $hasPaymentReport;
        $this->hasReplies = $hasReplies;
        $this->hasReservation = $hasReservation;
        $this->hasResolvedBy = $hasResolvedBy;
        $this->hasTask = $hasTask;
        $this->hasTasks = $hasTasks;
        $this->hasTerrain = $hasTerrain;
        $this->inboundEmailId = $inboundEmailId;
        $this->invoiceId = $invoiceId;
        $this->limit = $limit;
        $this->mentionedUserId = $mentionedUserId;
        $this->meterId = $meterId;
        $this->page = $page;
        $this->parentId = $parentId;
        $this->paymentId = $paymentId;
        $this->paymentReportId = $paymentReportId;
        $this->pinned = $pinned;
        $this->replyId = $replyId;
        $this->reservationId = $reservationId;
        $this->resolvedAt = $resolvedAt;
        $this->resolvedById = $resolvedById;
        $this->sanitizedContent = $sanitizedContent;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->style = $style;
        $this->taskId = $taskId;
        $this->terrainId = $terrainId;
        $this->updatedAt = $updatedAt;
    }

}
