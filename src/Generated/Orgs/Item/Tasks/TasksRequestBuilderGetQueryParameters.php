<?php

namespace Tillor\Generated\Orgs\Item\Tasks;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists tasks with pagination, filtering, and sorting.
*/
class TasksRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $actionChosenAt 
    */
    public ?string $actionChosenAt = null;
    
    /**
     * @var string|null $actionChosenById 
    */
    public ?string $actionChosenById = null;
    
    /**
     * @var string|null $actionId 
    */
    public ?string $actionId = null;
    
    /**
     * @var string|null $actionNote 
    */
    public ?string $actionNote = null;
    
    /**
     * @var string|null $assigneeGroupId 
    */
    public ?string $assigneeGroupId = null;
    
    /**
     * @var string|null $assigneeId 
    */
    public ?string $assigneeId = null;
    
    /**
     * @var string|null $assigneeOrderId 
    */
    public ?string $assigneeOrderId = null;
    
    /**
     * @var string|null $attachmentId 
    */
    public ?string $attachmentId = null;
    
    /**
     * @var string|null $auditLogId 
    */
    public ?string $auditLogId = null;
    
    /**
     * @var string|null $bankAccountTransactionId 
    */
    public ?string $bankAccountTransactionId = null;
    
    /**
     * @var string|null $blockedById 
    */
    public ?string $blockedById = null;
    
    /**
     * @var string|null $blockingId 
    */
    public ?string $blockingId = null;
    
    /**
     * @var string|null $chosenActionId 
    */
    public ?string $chosenActionId = null;
    
    /**
     * @var string|null $commentId 
    */
    public ?string $commentId = null;
    
    /**
     * @var string|null $completedAt 
    */
    public ?string $completedAt = null;
    
    /**
     * @var bool|null $completionLocked 
    */
    public ?bool $completionLocked = null;
    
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
     * @var string|null $customFields 
    */
    public ?string $customFields = null;
    
    /**
     * @var string|null $deadlineNotifiedAt 
    */
    public ?string $deadlineNotifiedAt = null;
    
    /**
     * @var string|null $description 
    */
    public ?string $description = null;
    
    /**
     * @var string|null $dueDate 
    */
    public ?string $dueDate = null;
    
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
     * @var string|null $filter 
    */
    public ?string $filter = null;
    
    /**
     * @var bool|null $hasActionChosenBy 
    */
    public ?bool $hasActionChosenBy = null;
    
    /**
     * @var bool|null $hasActions 
    */
    public ?bool $hasActions = null;
    
    /**
     * @var bool|null $hasAssigneeGroups 
    */
    public ?bool $hasAssigneeGroups = null;
    
    /**
     * @var bool|null $hasAssigneeOrders 
    */
    public ?bool $hasAssigneeOrders = null;
    
    /**
     * @var bool|null $hasAssignees 
    */
    public ?bool $hasAssignees = null;
    
    /**
     * @var bool|null $hasAttachments 
    */
    public ?bool $hasAttachments = null;
    
    /**
     * @var bool|null $hasAuditLogs 
    */
    public ?bool $hasAuditLogs = null;
    
    /**
     * @var bool|null $hasBankAccountTransactions 
    */
    public ?bool $hasBankAccountTransactions = null;
    
    /**
     * @var bool|null $hasBlockedBy 
    */
    public ?bool $hasBlockedBy = null;
    
    /**
     * @var bool|null $hasBlocking 
    */
    public ?bool $hasBlocking = null;
    
    /**
     * @var bool|null $hasChosenAction 
    */
    public ?bool $hasChosenAction = null;
    
    /**
     * @var bool|null $hasComment 
    */
    public ?bool $hasComment = null;
    
    /**
     * @var bool|null $hasComments 
    */
    public ?bool $hasComments = null;
    
    /**
     * @var bool|null $hasCreatedBy 
    */
    public ?bool $hasCreatedBy = null;
    
    /**
     * @var bool|null $hasCustomers 
    */
    public ?bool $hasCustomers = null;
    
    /**
     * @var bool|null $hasEventLogs 
    */
    public ?bool $hasEventLogs = null;
    
    /**
     * @var bool|null $hasInboxThreads 
    */
    public ?bool $hasInboxThreads = null;
    
    /**
     * @var bool|null $hasInvoices 
    */
    public ?bool $hasInvoices = null;
    
    /**
     * @var bool|null $hasLabels 
    */
    public ?bool $hasLabels = null;
    
    /**
     * @var bool|null $hasMeters 
    */
    public ?bool $hasMeters = null;
    
    /**
     * @var bool|null $hasNoActionChosenBy 
    */
    public ?bool $hasNoActionChosenBy = null;
    
    /**
     * @var bool|null $hasNoActions 
    */
    public ?bool $hasNoActions = null;
    
    /**
     * @var bool|null $hasNoAssigneeGroups 
    */
    public ?bool $hasNoAssigneeGroups = null;
    
    /**
     * @var bool|null $hasNoAssigneeOrders 
    */
    public ?bool $hasNoAssigneeOrders = null;
    
    /**
     * @var bool|null $hasNoAssignees 
    */
    public ?bool $hasNoAssignees = null;
    
    /**
     * @var bool|null $hasNoAttachments 
    */
    public ?bool $hasNoAttachments = null;
    
    /**
     * @var bool|null $hasNoAuditLogs 
    */
    public ?bool $hasNoAuditLogs = null;
    
    /**
     * @var bool|null $hasNoBankAccountTransactions 
    */
    public ?bool $hasNoBankAccountTransactions = null;
    
    /**
     * @var bool|null $hasNoBlockedBy 
    */
    public ?bool $hasNoBlockedBy = null;
    
    /**
     * @var bool|null $hasNoBlocking 
    */
    public ?bool $hasNoBlocking = null;
    
    /**
     * @var bool|null $hasNoChosenAction 
    */
    public ?bool $hasNoChosenAction = null;
    
    /**
     * @var bool|null $hasNoComment 
    */
    public ?bool $hasNoComment = null;
    
    /**
     * @var bool|null $hasNoComments 
    */
    public ?bool $hasNoComments = null;
    
    /**
     * @var bool|null $hasNoCreatedBy 
    */
    public ?bool $hasNoCreatedBy = null;
    
    /**
     * @var bool|null $hasNoCustomers 
    */
    public ?bool $hasNoCustomers = null;
    
    /**
     * @var bool|null $hasNoEventLogs 
    */
    public ?bool $hasNoEventLogs = null;
    
    /**
     * @var bool|null $hasNoInboxThreads 
    */
    public ?bool $hasNoInboxThreads = null;
    
    /**
     * @var bool|null $hasNoInvoices 
    */
    public ?bool $hasNoInvoices = null;
    
    /**
     * @var bool|null $hasNoLabels 
    */
    public ?bool $hasNoLabels = null;
    
    /**
     * @var bool|null $hasNoMeters 
    */
    public ?bool $hasNoMeters = null;
    
    /**
     * @var bool|null $hasNoParent 
    */
    public ?bool $hasNoParent = null;
    
    /**
     * @var bool|null $hasNoPrintQueueJobs 
    */
    public ?bool $hasNoPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasNoProducts 
    */
    public ?bool $hasNoProducts = null;
    
    /**
     * @var bool|null $hasNoReservations 
    */
    public ?bool $hasNoReservations = null;
    
    /**
     * @var bool|null $hasNoSubtasks 
    */
    public ?bool $hasNoSubtasks = null;
    
    /**
     * @var bool|null $hasNoTerrains 
    */
    public ?bool $hasNoTerrains = null;
    
    /**
     * @var bool|null $hasNoThreadComments 
    */
    public ?bool $hasNoThreadComments = null;
    
    /**
     * @var bool|null $hasNoTimeEntries 
    */
    public ?bool $hasNoTimeEntries = null;
    
    /**
     * @var bool|null $hasNoTimeTrackers 
    */
    public ?bool $hasNoTimeTrackers = null;
    
    /**
     * @var bool|null $hasNoViewMemberships 
    */
    public ?bool $hasNoViewMemberships = null;
    
    /**
     * @var bool|null $hasNoVoipCalls 
    */
    public ?bool $hasNoVoipCalls = null;
    
    /**
     * @var bool|null $hasParent 
    */
    public ?bool $hasParent = null;
    
    /**
     * @var bool|null $hasPrintQueueJobs 
    */
    public ?bool $hasPrintQueueJobs = null;
    
    /**
     * @var bool|null $hasProducts 
    */
    public ?bool $hasProducts = null;
    
    /**
     * @var bool|null $hasReservations 
    */
    public ?bool $hasReservations = null;
    
    /**
     * @var bool|null $hasSubtasks 
    */
    public ?bool $hasSubtasks = null;
    
    /**
     * @var bool|null $hasTerrains 
    */
    public ?bool $hasTerrains = null;
    
    /**
     * @var bool|null $hasThreadComments 
    */
    public ?bool $hasThreadComments = null;
    
    /**
     * @var bool|null $hasTimeEntries 
    */
    public ?bool $hasTimeEntries = null;
    
    /**
     * @var bool|null $hasTimeTrackers 
    */
    public ?bool $hasTimeTrackers = null;
    
    /**
     * @var bool|null $hasViewMemberships 
    */
    public ?bool $hasViewMemberships = null;
    
    /**
     * @var bool|null $hasVoipCalls 
    */
    public ?bool $hasVoipCalls = null;
    
    /**
     * @var string|null $inboxThreadId 
    */
    public ?string $inboxThreadId = null;
    
    /**
     * @var string|null $invoiceId 
    */
    public ?string $invoiceId = null;
    
    /**
     * @var string|null $labelId 
    */
    public ?string $labelId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $meterId 
    */
    public ?string $meterId = null;
    
    /**
     * @var string|null $name 
    */
    public ?string $name = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $parentId 
    */
    public ?string $parentId = null;
    
    /**
     * @var string|null $printQueueJobId 
    */
    public ?string $printQueueJobId = null;
    
    /**
     * @var string|null $priority 
    */
    public ?string $priority = null;
    
    /**
     * @var string|null $productId 
    */
    public ?string $productId = null;
    
    /**
     * @var string|null $remindAt 
    */
    public ?string $remindAt = null;
    
    /**
     * @var bool|null $remindByEmail 
    */
    public ?bool $remindByEmail = null;
    
    /**
     * @var bool|null $remindByPush 
    */
    public ?bool $remindByPush = null;
    
    /**
     * @var string|null $reminderSentAt 
    */
    public ?string $reminderSentAt = null;
    
    /**
     * @var string|null $remindRrule 
    */
    public ?string $remindRrule = null;
    
    /**
     * @var string|null $reservationId 
    */
    public ?string $reservationId = null;
    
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
     * @var float|null $sortOrder 
    */
    public ?float $sortOrder = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $subtaskId 
    */
    public ?string $subtaskId = null;
    
    /**
     * @var string|null $terrainId 
    */
    public ?string $terrainId = null;
    
    /**
     * @var string|null $threadCommentId 
    */
    public ?string $threadCommentId = null;
    
    /**
     * @var string|null $timeEntryId 
    */
    public ?string $timeEntryId = null;
    
    /**
     * @var string|null $timeTrackerId 
    */
    public ?string $timeTrackerId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * @var string|null $viewMembershipId 
    */
    public ?string $viewMembershipId = null;
    
    /**
     * @var string|null $voipCallId 
    */
    public ?string $voipCallId = null;
    
    /**
     * Instantiates a new TasksRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $actionChosenAt = null, ?string $actionChosenById = null, ?string $actionId = null, ?string $actionNote = null, ?string $assigneeGroupId = null, ?string $assigneeId = null, ?string $assigneeOrderId = null, ?string $attachmentId = null, ?string $auditLogId = null, ?string $bankAccountTransactionId = null, ?string $blockedById = null, ?string $blockingId = null, ?string $chosenActionId = null, ?string $commentId = null, ?string $completedAt = null, ?bool $completionLocked = null, ?string $createdAt = null, ?string $createdById = null, ?string $customerId = null, ?string $customFields = null, ?string $deadlineNotifiedAt = null, ?string $description = null, ?string $dueDate = null, ?array $escapedInclude = null, ?string $eventLogId = null, ?string $filter = null, ?bool $hasActionChosenBy = null, ?bool $hasActions = null, ?bool $hasAssigneeGroups = null, ?bool $hasAssigneeOrders = null, ?bool $hasAssignees = null, ?bool $hasAttachments = null, ?bool $hasAuditLogs = null, ?bool $hasBankAccountTransactions = null, ?bool $hasBlockedBy = null, ?bool $hasBlocking = null, ?bool $hasChosenAction = null, ?bool $hasComment = null, ?bool $hasComments = null, ?bool $hasCreatedBy = null, ?bool $hasCustomers = null, ?bool $hasEventLogs = null, ?bool $hasInboxThreads = null, ?bool $hasInvoices = null, ?bool $hasLabels = null, ?bool $hasMeters = null, ?bool $hasNoActionChosenBy = null, ?bool $hasNoActions = null, ?bool $hasNoAssigneeGroups = null, ?bool $hasNoAssigneeOrders = null, ?bool $hasNoAssignees = null, ?bool $hasNoAttachments = null, ?bool $hasNoAuditLogs = null, ?bool $hasNoBankAccountTransactions = null, ?bool $hasNoBlockedBy = null, ?bool $hasNoBlocking = null, ?bool $hasNoChosenAction = null, ?bool $hasNoComment = null, ?bool $hasNoComments = null, ?bool $hasNoCreatedBy = null, ?bool $hasNoCustomers = null, ?bool $hasNoEventLogs = null, ?bool $hasNoInboxThreads = null, ?bool $hasNoInvoices = null, ?bool $hasNoLabels = null, ?bool $hasNoMeters = null, ?bool $hasNoParent = null, ?bool $hasNoPrintQueueJobs = null, ?bool $hasNoProducts = null, ?bool $hasNoReservations = null, ?bool $hasNoSubtasks = null, ?bool $hasNoTerrains = null, ?bool $hasNoThreadComments = null, ?bool $hasNoTimeEntries = null, ?bool $hasNoTimeTrackers = null, ?bool $hasNoViewMemberships = null, ?bool $hasNoVoipCalls = null, ?bool $hasParent = null, ?bool $hasPrintQueueJobs = null, ?bool $hasProducts = null, ?bool $hasReservations = null, ?bool $hasSubtasks = null, ?bool $hasTerrains = null, ?bool $hasThreadComments = null, ?bool $hasTimeEntries = null, ?bool $hasTimeTrackers = null, ?bool $hasViewMemberships = null, ?bool $hasVoipCalls = null, ?string $inboxThreadId = null, ?string $invoiceId = null, ?string $labelId = null, ?int $limit = null, ?string $metadata = null, ?string $meterId = null, ?string $name = null, ?int $page = null, ?string $parentId = null, ?string $printQueueJobId = null, ?string $priority = null, ?string $productId = null, ?string $remindAt = null, ?bool $remindByEmail = null, ?bool $remindByPush = null, ?string $reminderSentAt = null, ?string $remindRrule = null, ?string $reservationId = null, ?string $search = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?float $sortOrder = null, ?string $status = null, ?string $subtaskId = null, ?string $terrainId = null, ?string $threadCommentId = null, ?string $timeEntryId = null, ?string $timeTrackerId = null, ?string $updatedAt = null, ?string $viewMembershipId = null, ?string $voipCallId = null) {
        $this->actionChosenAt = $actionChosenAt;
        $this->actionChosenById = $actionChosenById;
        $this->actionId = $actionId;
        $this->actionNote = $actionNote;
        $this->assigneeGroupId = $assigneeGroupId;
        $this->assigneeId = $assigneeId;
        $this->assigneeOrderId = $assigneeOrderId;
        $this->attachmentId = $attachmentId;
        $this->auditLogId = $auditLogId;
        $this->bankAccountTransactionId = $bankAccountTransactionId;
        $this->blockedById = $blockedById;
        $this->blockingId = $blockingId;
        $this->chosenActionId = $chosenActionId;
        $this->commentId = $commentId;
        $this->completedAt = $completedAt;
        $this->completionLocked = $completionLocked;
        $this->createdAt = $createdAt;
        $this->createdById = $createdById;
        $this->customerId = $customerId;
        $this->customFields = $customFields;
        $this->deadlineNotifiedAt = $deadlineNotifiedAt;
        $this->description = $description;
        $this->dueDate = $dueDate;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventLogId = $eventLogId;
        $this->filter = $filter;
        $this->hasActionChosenBy = $hasActionChosenBy;
        $this->hasActions = $hasActions;
        $this->hasAssigneeGroups = $hasAssigneeGroups;
        $this->hasAssigneeOrders = $hasAssigneeOrders;
        $this->hasAssignees = $hasAssignees;
        $this->hasAttachments = $hasAttachments;
        $this->hasAuditLogs = $hasAuditLogs;
        $this->hasBankAccountTransactions = $hasBankAccountTransactions;
        $this->hasBlockedBy = $hasBlockedBy;
        $this->hasBlocking = $hasBlocking;
        $this->hasChosenAction = $hasChosenAction;
        $this->hasComment = $hasComment;
        $this->hasComments = $hasComments;
        $this->hasCreatedBy = $hasCreatedBy;
        $this->hasCustomers = $hasCustomers;
        $this->hasEventLogs = $hasEventLogs;
        $this->hasInboxThreads = $hasInboxThreads;
        $this->hasInvoices = $hasInvoices;
        $this->hasLabels = $hasLabels;
        $this->hasMeters = $hasMeters;
        $this->hasNoActionChosenBy = $hasNoActionChosenBy;
        $this->hasNoActions = $hasNoActions;
        $this->hasNoAssigneeGroups = $hasNoAssigneeGroups;
        $this->hasNoAssigneeOrders = $hasNoAssigneeOrders;
        $this->hasNoAssignees = $hasNoAssignees;
        $this->hasNoAttachments = $hasNoAttachments;
        $this->hasNoAuditLogs = $hasNoAuditLogs;
        $this->hasNoBankAccountTransactions = $hasNoBankAccountTransactions;
        $this->hasNoBlockedBy = $hasNoBlockedBy;
        $this->hasNoBlocking = $hasNoBlocking;
        $this->hasNoChosenAction = $hasNoChosenAction;
        $this->hasNoComment = $hasNoComment;
        $this->hasNoComments = $hasNoComments;
        $this->hasNoCreatedBy = $hasNoCreatedBy;
        $this->hasNoCustomers = $hasNoCustomers;
        $this->hasNoEventLogs = $hasNoEventLogs;
        $this->hasNoInboxThreads = $hasNoInboxThreads;
        $this->hasNoInvoices = $hasNoInvoices;
        $this->hasNoLabels = $hasNoLabels;
        $this->hasNoMeters = $hasNoMeters;
        $this->hasNoParent = $hasNoParent;
        $this->hasNoPrintQueueJobs = $hasNoPrintQueueJobs;
        $this->hasNoProducts = $hasNoProducts;
        $this->hasNoReservations = $hasNoReservations;
        $this->hasNoSubtasks = $hasNoSubtasks;
        $this->hasNoTerrains = $hasNoTerrains;
        $this->hasNoThreadComments = $hasNoThreadComments;
        $this->hasNoTimeEntries = $hasNoTimeEntries;
        $this->hasNoTimeTrackers = $hasNoTimeTrackers;
        $this->hasNoViewMemberships = $hasNoViewMemberships;
        $this->hasNoVoipCalls = $hasNoVoipCalls;
        $this->hasParent = $hasParent;
        $this->hasPrintQueueJobs = $hasPrintQueueJobs;
        $this->hasProducts = $hasProducts;
        $this->hasReservations = $hasReservations;
        $this->hasSubtasks = $hasSubtasks;
        $this->hasTerrains = $hasTerrains;
        $this->hasThreadComments = $hasThreadComments;
        $this->hasTimeEntries = $hasTimeEntries;
        $this->hasTimeTrackers = $hasTimeTrackers;
        $this->hasViewMemberships = $hasViewMemberships;
        $this->hasVoipCalls = $hasVoipCalls;
        $this->inboxThreadId = $inboxThreadId;
        $this->invoiceId = $invoiceId;
        $this->labelId = $labelId;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->meterId = $meterId;
        $this->name = $name;
        $this->page = $page;
        $this->parentId = $parentId;
        $this->printQueueJobId = $printQueueJobId;
        $this->priority = $priority;
        $this->productId = $productId;
        $this->remindAt = $remindAt;
        $this->remindByEmail = $remindByEmail;
        $this->remindByPush = $remindByPush;
        $this->reminderSentAt = $reminderSentAt;
        $this->remindRrule = $remindRrule;
        $this->reservationId = $reservationId;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
        $this->subtaskId = $subtaskId;
        $this->terrainId = $terrainId;
        $this->threadCommentId = $threadCommentId;
        $this->timeEntryId = $timeEntryId;
        $this->timeTrackerId = $timeTrackerId;
        $this->updatedAt = $updatedAt;
        $this->viewMembershipId = $viewMembershipId;
        $this->voipCallId = $voipCallId;
    }

}
