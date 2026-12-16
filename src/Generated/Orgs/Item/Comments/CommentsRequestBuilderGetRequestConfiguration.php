<?php

namespace Tillor\Generated\Orgs\Item\Comments;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CommentsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CommentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CommentsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CommentsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CommentsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CommentsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CommentsRequestBuilderGetQueryParameters.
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
     * @return CommentsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $attachmentId = null, ?string $auditLogId = null, ?string $content = null, ?string $createdAt = null, ?string $createdById = null, ?string $customerId = null, ?string $emailReplyTokenId = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?bool $hasAttachments = null, ?bool $hasAuditLogs = null, ?bool $hasCreatedBy = null, ?bool $hasCustomer = null, ?bool $hasEmailReplyTokens = null, ?bool $hasEventLogs = null, ?bool $hasInvoice = null, ?bool $hasMentionedUsers = null, ?bool $hasMeter = null, ?bool $hasNoAttachments = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoCreatedBy = null, ?bool $hasNoCustomer = null, ?bool $hasNoEmailReplyTokens = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInvoice = null, ?bool $hasNoMentionedUsers = null, ?bool $hasNoMeter = null, ?bool $hasNoParent = null, ?bool $hasNoPayment = null, ?bool $hasNoPaymentReport = null, ?bool $hasNoReplies = null, ?bool $hasNoReservation = null, ?bool $hasNoResolvedBy = null, ?bool $hasNoTask = null, ?bool $hasNoTasks = null, ?bool $hasNoTerrain = null, ?bool $hasParent = null, ?bool $hasPayment = null, ?bool $hasPaymentReport = null, ?bool $hasReplies = null, ?bool $hasReservation = null, ?bool $hasResolvedBy = null, ?bool $hasTask = null, ?bool $hasTasks = null, ?bool $hasTerrain = null, ?string $inboundEmailId = null, ?string $invoiceId = null, ?int $limit = null, ?string $mentionedUserId = null, ?string $meterId = null, ?int $page = null, ?string $parentId = null, ?string $paymentId = null, ?string $paymentReportId = null, ?bool $pinned = null, ?string $replyId = null, ?string $reservationId = null, ?string $resolvedAt = null, ?string $resolvedById = null, ?string $sanitizedContent = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $style = null, ?string $taskId = null, ?string $terrainId = null, ?string $updatedAt = null): CommentsRequestBuilderGetQueryParameters {
        return new CommentsRequestBuilderGetQueryParameters($attachmentId, $auditLogId, $content, $createdAt, $createdById, $customerId, $emailReplyTokenId, $escapedInclude, $eventLogId, $hasAttachments, $hasAuditLogs, $hasCreatedBy, $hasCustomer, $hasEmailReplyTokens, $hasEventLogs, $hasInvoice, $hasMentionedUsers, $hasMeter, $hasNoAttachments, $hasNoAuditLogs, $hasNoCreatedBy, $hasNoCustomer, $hasNoEmailReplyTokens, $hasNoEventLogs, $hasNoInvoice, $hasNoMentionedUsers, $hasNoMeter, $hasNoParent, $hasNoPayment, $hasNoPaymentReport, $hasNoReplies, $hasNoReservation, $hasNoResolvedBy, $hasNoTask, $hasNoTasks, $hasNoTerrain, $hasParent, $hasPayment, $hasPaymentReport, $hasReplies, $hasReservation, $hasResolvedBy, $hasTask, $hasTasks, $hasTerrain, $inboundEmailId, $invoiceId, $limit, $mentionedUserId, $meterId, $page, $parentId, $paymentId, $paymentReportId, $pinned, $replyId, $reservationId, $resolvedAt, $resolvedById, $sanitizedContent, $search, $sortBy, $sortDir, $style, $taskId, $terrainId, $updatedAt);
    }

}
