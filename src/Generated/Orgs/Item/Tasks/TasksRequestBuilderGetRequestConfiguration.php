<?php

namespace Tillor\Generated\Orgs\Item\Tasks;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class TasksRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var TasksRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?TasksRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new TasksRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param TasksRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?TasksRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new TasksRequestBuilderGetQueryParameters.
     * @param string|null $actionChosenAt 
     * @param string|null $actionChosenById 
     * @param string|null $actionId 
     * @param string|null $actionNote 
     * @param string|null $assigneeGroupId 
     * @param string|null $assigneeId 
     * @param string|null $assigneeOrderId 
     * @param string|null $attachmentId 
     * @param string|null $auditLogId 
     * @param string|null $bankAccountTransactionId 
     * @param string|null $blockedById 
     * @param string|null $blockingId 
     * @param string|null $chosenActionId 
     * @param string|null $commentId 
     * @param string|null $completedAt 
     * @param bool|null $completionLocked 
     * @param string|null $createdAt 
     * @param string|null $createdById 
     * @param string|null $customerId 
     * @param string|null $customFields 
     * @param string|null $deadlineNotifiedAt 
     * @param string|null $description 
     * @param string|null $dueDate 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventLogId 
     * @param string|null $filter 
     * @param bool|null $hasActionChosenBy 
     * @param bool|null $hasActions 
     * @param bool|null $hasAssigneeGroups 
     * @param bool|null $hasAssigneeOrders 
     * @param bool|null $hasAssignees 
     * @param bool|null $hasAttachments 
     * @param bool|null $hasAuditLogs 
     * @param bool|null $hasBankAccountTransactions 
     * @param bool|null $hasBlockedBy 
     * @param bool|null $hasBlocking 
     * @param bool|null $hasChosenAction 
     * @param bool|null $hasComment 
     * @param bool|null $hasComments 
     * @param bool|null $hasCreatedBy 
     * @param bool|null $hasCustomers 
     * @param bool|null $hasEventLogs 
     * @param bool|null $hasInboxThreads 
     * @param bool|null $hasInvoices 
     * @param bool|null $hasLabels 
     * @param bool|null $hasMeters 
     * @param bool|null $hasNoActionChosenBy 
     * @param bool|null $hasNoActions 
     * @param bool|null $hasNoAssigneeGroups 
     * @param bool|null $hasNoAssigneeOrders 
     * @param bool|null $hasNoAssignees 
     * @param bool|null $hasNoAttachments 
     * @param bool|null $hasNoAuditLogs 
     * @param bool|null $hasNoBankAccountTransactions 
     * @param bool|null $hasNoBlockedBy 
     * @param bool|null $hasNoBlocking 
     * @param bool|null $hasNoChosenAction 
     * @param bool|null $hasNoComment 
     * @param bool|null $hasNoComments 
     * @param bool|null $hasNoCreatedBy 
     * @param bool|null $hasNoCustomers 
     * @param bool|null $hasNoEventLogs 
     * @param bool|null $hasNoInboxThreads 
     * @param bool|null $hasNoInvoices 
     * @param bool|null $hasNoLabels 
     * @param bool|null $hasNoMeters 
     * @param bool|null $hasNoParent 
     * @param bool|null $hasNoPrintQueueJobs 
     * @param bool|null $hasNoProducts 
     * @param bool|null $hasNoReservations 
     * @param bool|null $hasNoSubtasks 
     * @param bool|null $hasNoTerrains 
     * @param bool|null $hasNoThreadComments 
     * @param bool|null $hasNoTimeEntries 
     * @param bool|null $hasNoTimeTrackers 
     * @param bool|null $hasNoViewMemberships 
     * @param bool|null $hasNoVoipCalls 
     * @param bool|null $hasParent 
     * @param bool|null $hasPrintQueueJobs 
     * @param bool|null $hasProducts 
     * @param bool|null $hasReservations 
     * @param bool|null $hasSubtasks 
     * @param bool|null $hasTerrains 
     * @param bool|null $hasThreadComments 
     * @param bool|null $hasTimeEntries 
     * @param bool|null $hasTimeTrackers 
     * @param bool|null $hasViewMemberships 
     * @param bool|null $hasVoipCalls 
     * @param string|null $inboxThreadId 
     * @param string|null $invoiceId 
     * @param string|null $labelId 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $meterId 
     * @param string|null $name 
     * @param int|null $page 
     * @param string|null $parentId 
     * @param string|null $printQueueJobId 
     * @param string|null $priority 
     * @param string|null $productId 
     * @param string|null $remindAt 
     * @param bool|null $remindByEmail 
     * @param bool|null $remindByPush 
     * @param string|null $reminderSentAt 
     * @param string|null $remindRrule 
     * @param string|null $reservationId 
     * @param string|null $search 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param float|null $sortOrder 
     * @param string|null $status 
     * @param string|null $subtaskId 
     * @param string|null $terrainId 
     * @param string|null $threadCommentId 
     * @param string|null $timeEntryId 
     * @param string|null $timeTrackerId 
     * @param string|null $updatedAt 
     * @param string|null $viewMembershipId 
     * @param string|null $voipCallId 
     * @return TasksRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $actionChosenAt = null, ?string $actionChosenById = null, ?string $actionId = null, ?string $actionNote = null, ?string $assigneeGroupId = null, ?string $assigneeId = null, ?string $assigneeOrderId = null, ?string $attachmentId = null, ?string $auditLogId = null, ?string $bankAccountTransactionId = null, ?string $blockedById = null, ?string $blockingId = null, ?string $chosenActionId = null, ?string $commentId = null, ?string $completedAt = null, ?bool $completionLocked = null, ?string $createdAt = null, ?string $createdById = null, ?string $customerId = null, ?string $customFields = null, ?string $deadlineNotifiedAt = null, ?string $description = null, ?string $dueDate = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $filter = null, ?bool $hasActionChosenBy = null, ?bool $hasActions = null, ?bool $hasAssigneeGroups = null, ?bool $hasAssigneeOrders = null, ?bool $hasAssignees = null, ?bool $hasAttachments = null, ?bool $hasAuditLogs = null, ?bool $hasBankAccountTransactions = null, ?bool $hasBlockedBy = null, ?bool $hasBlocking = null, ?bool $hasChosenAction = null, ?bool $hasComment = null, ?bool $hasComments = null, ?bool $hasCreatedBy = null, ?bool $hasCustomers = null, ?bool $hasEventLogs = null, ?bool $hasInboxThreads = null, ?bool $hasInvoices = null, ?bool $hasLabels = null, ?bool $hasMeters = null, ?bool $hasNoActionChosenBy = null, ?bool $hasNoActions = null, ?bool $hasNoAssigneeGroups = null, ?bool $hasNoAssigneeOrders = null, ?bool $hasNoAssignees = null, ?bool $hasNoAttachments = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoBankAccountTransactions = null, ?bool $hasNoBlockedBy = null, ?bool $hasNoBlocking = null, ?bool $hasNoChosenAction = null, ?bool $hasNoComment = null, ?bool $hasNoComments = null, ?bool $hasNoCreatedBy = null, ?bool $hasNoCustomers = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInboxThreads = null, ?bool $hasNoInvoices = null, ?bool $hasNoLabels = null, ?bool $hasNoMeters = null, ?bool $hasNoParent = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasNoProducts = null, ?bool $hasNoReservations = null, ?bool $hasNoSubtasks = null, ?bool $hasNoTerrains = null, ?bool $hasNoThreadComments = null, ?bool $hasNoTimeEntries = null, ?bool $hasNoTimeTrackers = null, ?bool $hasNoViewMemberships = null, ?bool $hasNoVoipCalls = null, ?bool $hasParent = null, ?bool $hasPrintQueueJobs = null, ?bool $hasProducts = null, ?bool $hasReservations = null, ?bool $hasSubtasks = null, ?bool $hasTerrains = null, ?bool $hasThreadComments = null, ?bool $hasTimeEntries = null, ?bool $hasTimeTrackers = null, ?bool $hasViewMemberships = null, ?bool $hasVoipCalls = null, ?string $inboxThreadId = null, ?string $invoiceId = null, ?string $labelId = null, ?int $limit = null, ?string $metadata = null, ?string $meterId = null, ?string $name = null, ?int $page = null, ?string $parentId = null, ?string $printQueueJobId = null, ?string $priority = null, ?string $productId = null, ?string $remindAt = null, ?bool $remindByEmail = null, ?bool $remindByPush = null, ?string $reminderSentAt = null, ?string $remindRrule = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?float $sortOrder = null, ?string $status = null, ?string $subtaskId = null, ?string $terrainId = null, ?string $threadCommentId = null, ?string $timeEntryId = null, ?string $timeTrackerId = null, ?string $updatedAt = null, ?string $viewMembershipId = null, ?string $voipCallId = null): TasksRequestBuilderGetQueryParameters {
        return new TasksRequestBuilderGetQueryParameters($actionChosenAt, $actionChosenById, $actionId, $actionNote, $assigneeGroupId, $assigneeId, $assigneeOrderId, $attachmentId, $auditLogId, $bankAccountTransactionId, $blockedById, $blockingId, $chosenActionId, $commentId, $completedAt, $completionLocked, $createdAt, $createdById, $customerId, $customFields, $deadlineNotifiedAt, $description, $dueDate, $escapedInclude, $eventLogId, $filter, $hasActionChosenBy, $hasActions, $hasAssigneeGroups, $hasAssigneeOrders, $hasAssignees, $hasAttachments, $hasAuditLogs, $hasBankAccountTransactions, $hasBlockedBy, $hasBlocking, $hasChosenAction, $hasComment, $hasComments, $hasCreatedBy, $hasCustomers, $hasEventLogs, $hasInboxThreads, $hasInvoices, $hasLabels, $hasMeters, $hasNoActionChosenBy, $hasNoActions, $hasNoAssigneeGroups, $hasNoAssigneeOrders, $hasNoAssignees, $hasNoAttachments, $hasNoAuditLogs, $hasNoBankAccountTransactions, $hasNoBlockedBy, $hasNoBlocking, $hasNoChosenAction, $hasNoComment, $hasNoComments, $hasNoCreatedBy, $hasNoCustomers, $hasNoEventLogs, $hasNoInboxThreads, $hasNoInvoices, $hasNoLabels, $hasNoMeters, $hasNoParent, $hasNoPrintQueueJobs, $hasNoProducts, $hasNoReservations, $hasNoSubtasks, $hasNoTerrains, $hasNoThreadComments, $hasNoTimeEntries, $hasNoTimeTrackers, $hasNoViewMemberships, $hasNoVoipCalls, $hasParent, $hasPrintQueueJobs, $hasProducts, $hasReservations, $hasSubtasks, $hasTerrains, $hasThreadComments, $hasTimeEntries, $hasTimeTrackers, $hasViewMemberships, $hasVoipCalls, $inboxThreadId, $invoiceId, $labelId, $limit, $metadata, $meterId, $name, $page, $parentId, $printQueueJobId, $priority, $productId, $remindAt, $remindByEmail, $remindByPush, $reminderSentAt, $remindRrule, $reservationId, $search, $sortBy, $sortDir, $sortOrder, $status, $subtaskId, $terrainId, $threadCommentId, $timeEntryId, $timeTrackerId, $updatedAt, $viewMembershipId, $voipCallId);
    }

}
