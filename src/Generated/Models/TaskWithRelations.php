<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DateTime|null $actionChosenAt The actionChosenAt property
    */
    private ?DateTime $actionChosenAt = null;
    
    /**
     * @var TaskWithRelations_actionChosenBy|null $actionChosenBy The actionChosenBy property
    */
    private ?TaskWithRelations_actionChosenBy $actionChosenBy = null;
    
    /**
     * @var string|null $actionChosenById The actionChosenById property
    */
    private ?string $actionChosenById = null;
    
    /**
     * @var string|null $actionNote The actionNote property
    */
    private ?string $actionNote = null;
    
    /**
     * @var array<TaskActions>|null $actions The actions property
    */
    private ?array $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<TaskWithRelations_assigneeGroups>|null $assigneeGroups The assigneeGroups property
    */
    private ?array $assigneeGroups = null;
    
    /**
     * @var array<User>|null $assignees The assignees property
    */
    private ?array $assignees = null;
    
    /**
     * @var array<TaskWithRelations_attachments>|null $attachments The attachments property
    */
    private ?array $attachments = null;
    
    /**
     * @var array<TaskBankAccountTransactions>|null $bankAccountTransactions The bankAccountTransactions property
    */
    private ?array $bankAccountTransactions = null;
    
    /**
     * @var array<TaskWithRelations_blockedBy>|null $blockedBy The blockedBy property
    */
    private ?array $blockedBy = null;
    
    /**
     * @var array<TaskWithRelations_blocking>|null $blocking The blocking property
    */
    private ?array $blocking = null;
    
    /**
     * @var TaskWithRelations_chosenAction|null $chosenAction The chosenAction property
    */
    private ?TaskWithRelations_chosenAction $chosenAction = null;
    
    /**
     * @var string|null $chosenActionId The chosenActionId property
    */
    private ?string $chosenActionId = null;
    
    /**
     * @var TaskWithRelations_comment|null $comment The comment property
    */
    private ?TaskWithRelations_comment $comment = null;
    
    /**
     * @var string|null $commentId The commentId property
    */
    private ?string $commentId = null;
    
    /**
     * @var DateTime|null $completedAt The completedAt property
    */
    private ?DateTime $completedAt = null;
    
    /**
     * @var bool|null $completionLocked The completionLocked property
    */
    private ?bool $completionLocked = null;
    
    /**
     * @var TaskWithRelations_count|null $count The count property
    */
    private ?TaskWithRelations_count $count = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var TaskWithRelations_createdBy|null $createdBy The createdBy property
    */
    private ?TaskWithRelations_createdBy $createdBy = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
    /**
     * @var array<Customer>|null $customers The customers property
    */
    private ?array $customers = null;
    
    /**
     * @var DateTime|null $deadlineNotifiedAt The deadlineNotifiedAt property
    */
    private ?DateTime $deadlineNotifiedAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var DateTime|null $dueDate The dueDate property
    */
    private ?DateTime $dueDate = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<TaskInboxThreads>|null $inboxThreads The inboxThreads property
    */
    private ?array $inboxThreads = null;
    
    /**
     * @var array<TaskWithRelations_invoices>|null $invoices The invoices property
    */
    private ?array $invoices = null;
    
    /**
     * @var array<TaskWithRelations_labels>|null $labels The labels property
    */
    private ?array $labels = null;
    
    /**
     * @var TaskWithRelations_metadata|null $metadata The metadata property
    */
    private ?TaskWithRelations_metadata $metadata = null;
    
    /**
     * @var array<TaskWithRelations_meters>|null $meters The meters property
    */
    private ?array $meters = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var TaskWithRelations_parent|null $parent The parent property
    */
    private ?TaskWithRelations_parent $parent = null;
    
    /**
     * @var string|null $parentId The parentId property
    */
    private ?string $parentId = null;
    
    /**
     * @var TaskWithRelations_priority|null $priority The priority property
    */
    private ?TaskWithRelations_priority $priority = null;
    
    /**
     * @var array<TaskWithRelations_products>|null $products The products property
    */
    private ?array $products = null;
    
    /**
     * @var DateTime|null $remindAt The remindAt property
    */
    private ?DateTime $remindAt = null;
    
    /**
     * @var bool|null $remindByEmail The remindByEmail property
    */
    private ?bool $remindByEmail = null;
    
    /**
     * @var bool|null $remindByPush The remindByPush property
    */
    private ?bool $remindByPush = null;
    
    /**
     * @var DateTime|null $reminderSentAt The reminderSentAt property
    */
    private ?DateTime $reminderSentAt = null;
    
    /**
     * @var string|null $remindRrule The remindRrule property
    */
    private ?string $remindRrule = null;
    
    /**
     * @var array<TaskWithRelations_reservations>|null $reservations The reservations property
    */
    private ?array $reservations = null;
    
    /**
     * @var float|null $sortOrder The sortOrder property
    */
    private ?float $sortOrder = null;
    
    /**
     * @var TaskWithRelations_status|null $status The status property
    */
    private ?TaskWithRelations_status $status = null;
    
    /**
     * @var array<TaskWithRelations_subtasks>|null $subtasks The subtasks property
    */
    private ?array $subtasks = null;
    
    /**
     * @var array<TaskWithRelations_terrains>|null $terrains The terrains property
    */
    private ?array $terrains = null;
    
    /**
     * @var array<CommentWithCreatedBy>|null $threadComments The threadComments property
    */
    private ?array $threadComments = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var array<TaskViewTaskWithView>|null $viewMemberships The viewMemberships property
    */
    private ?array $viewMemberships = null;
    
    /**
     * @var array<TaskVoipCalls>|null $voipCalls The voipCalls property
    */
    private ?array $voipCalls = null;
    
    /**
     * Instantiates a new TaskWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskWithRelations {
        return new TaskWithRelations();
    }

    /**
     * Gets the actionChosenAt property value. The actionChosenAt property
     * @return DateTime|null
    */
    public function getActionChosenAt(): ?DateTime {
        return $this->actionChosenAt;
    }

    /**
     * Gets the actionChosenBy property value. The actionChosenBy property
     * @return TaskWithRelations_actionChosenBy|null
    */
    public function getActionChosenBy(): ?TaskWithRelations_actionChosenBy {
        return $this->actionChosenBy;
    }

    /**
     * Gets the actionChosenById property value. The actionChosenById property
     * @return string|null
    */
    public function getActionChosenById(): ?string {
        return $this->actionChosenById;
    }

    /**
     * Gets the actionNote property value. The actionNote property
     * @return string|null
    */
    public function getActionNote(): ?string {
        return $this->actionNote;
    }

    /**
     * Gets the actions property value. The actions property
     * @return array<TaskActions>|null
    */
    public function getActions(): ?array {
        return $this->actions;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the assigneeGroups property value. The assigneeGroups property
     * @return array<TaskWithRelations_assigneeGroups>|null
    */
    public function getAssigneeGroups(): ?array {
        return $this->assigneeGroups;
    }

    /**
     * Gets the assignees property value. The assignees property
     * @return array<User>|null
    */
    public function getAssignees(): ?array {
        return $this->assignees;
    }

    /**
     * Gets the attachments property value. The attachments property
     * @return array<TaskWithRelations_attachments>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the bankAccountTransactions property value. The bankAccountTransactions property
     * @return array<TaskBankAccountTransactions>|null
    */
    public function getBankAccountTransactions(): ?array {
        return $this->bankAccountTransactions;
    }

    /**
     * Gets the blockedBy property value. The blockedBy property
     * @return array<TaskWithRelations_blockedBy>|null
    */
    public function getBlockedBy(): ?array {
        return $this->blockedBy;
    }

    /**
     * Gets the blocking property value. The blocking property
     * @return array<TaskWithRelations_blocking>|null
    */
    public function getBlocking(): ?array {
        return $this->blocking;
    }

    /**
     * Gets the chosenAction property value. The chosenAction property
     * @return TaskWithRelations_chosenAction|null
    */
    public function getChosenAction(): ?TaskWithRelations_chosenAction {
        return $this->chosenAction;
    }

    /**
     * Gets the chosenActionId property value. The chosenActionId property
     * @return string|null
    */
    public function getChosenActionId(): ?string {
        return $this->chosenActionId;
    }

    /**
     * Gets the comment property value. The comment property
     * @return TaskWithRelations_comment|null
    */
    public function getComment(): ?TaskWithRelations_comment {
        return $this->comment;
    }

    /**
     * Gets the commentId property value. The commentId property
     * @return string|null
    */
    public function getCommentId(): ?string {
        return $this->commentId;
    }

    /**
     * Gets the completedAt property value. The completedAt property
     * @return DateTime|null
    */
    public function getCompletedAt(): ?DateTime {
        return $this->completedAt;
    }

    /**
     * Gets the completionLocked property value. The completionLocked property
     * @return bool|null
    */
    public function getCompletionLocked(): ?bool {
        return $this->completionLocked;
    }

    /**
     * Gets the _count property value. The count property
     * @return TaskWithRelations_count|null
    */
    public function getCount(): ?TaskWithRelations_count {
        return $this->count;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. The createdBy property
     * @return TaskWithRelations_createdBy|null
    */
    public function getCreatedBy(): ?TaskWithRelations_createdBy {
        return $this->createdBy;
    }

    /**
     * Gets the createdById property value. The createdById property
     * @return string|null
    */
    public function getCreatedById(): ?string {
        return $this->createdById;
    }

    /**
     * Gets the customers property value. The customers property
     * @return array<Customer>|null
    */
    public function getCustomers(): ?array {
        return $this->customers;
    }

    /**
     * Gets the deadlineNotifiedAt property value. The deadlineNotifiedAt property
     * @return DateTime|null
    */
    public function getDeadlineNotifiedAt(): ?DateTime {
        return $this->deadlineNotifiedAt;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the dueDate property value. The dueDate property
     * @return DateTime|null
    */
    public function getDueDate(): ?DateTime {
        return $this->dueDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actionChosenAt' => fn(ParseNode $n) => $o->setActionChosenAt($n->getDateTimeValue()),
            'actionChosenBy' => fn(ParseNode $n) => $o->setActionChosenBy($n->getObjectValue([TaskWithRelations_actionChosenBy::class, 'createFromDiscriminatorValue'])),
            'actionChosenById' => fn(ParseNode $n) => $o->setActionChosenById($n->getStringValue()),
            'actionNote' => fn(ParseNode $n) => $o->setActionNote($n->getStringValue()),
            'actions' => fn(ParseNode $n) => $o->setActions($n->getCollectionOfObjectValues([TaskActions::class, 'createFromDiscriminatorValue'])),
            'assigneeGroups' => fn(ParseNode $n) => $o->setAssigneeGroups($n->getCollectionOfObjectValues([TaskWithRelations_assigneeGroups::class, 'createFromDiscriminatorValue'])),
            'assignees' => fn(ParseNode $n) => $o->setAssignees($n->getCollectionOfObjectValues([User::class, 'createFromDiscriminatorValue'])),
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([TaskWithRelations_attachments::class, 'createFromDiscriminatorValue'])),
            'bankAccountTransactions' => fn(ParseNode $n) => $o->setBankAccountTransactions($n->getCollectionOfObjectValues([TaskBankAccountTransactions::class, 'createFromDiscriminatorValue'])),
            'blockedBy' => fn(ParseNode $n) => $o->setBlockedBy($n->getCollectionOfObjectValues([TaskWithRelations_blockedBy::class, 'createFromDiscriminatorValue'])),
            'blocking' => fn(ParseNode $n) => $o->setBlocking($n->getCollectionOfObjectValues([TaskWithRelations_blocking::class, 'createFromDiscriminatorValue'])),
            'chosenAction' => fn(ParseNode $n) => $o->setChosenAction($n->getObjectValue([TaskWithRelations_chosenAction::class, 'createFromDiscriminatorValue'])),
            'chosenActionId' => fn(ParseNode $n) => $o->setChosenActionId($n->getStringValue()),
            'comment' => fn(ParseNode $n) => $o->setComment($n->getObjectValue([TaskWithRelations_comment::class, 'createFromDiscriminatorValue'])),
            'commentId' => fn(ParseNode $n) => $o->setCommentId($n->getStringValue()),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'completionLocked' => fn(ParseNode $n) => $o->setCompletionLocked($n->getBooleanValue()),
            '_count' => fn(ParseNode $n) => $o->setCount($n->getObjectValue([TaskWithRelations_count::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getObjectValue([TaskWithRelations_createdBy::class, 'createFromDiscriminatorValue'])),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'customers' => fn(ParseNode $n) => $o->setCustomers($n->getCollectionOfObjectValues([Customer::class, 'createFromDiscriminatorValue'])),
            'deadlineNotifiedAt' => fn(ParseNode $n) => $o->setDeadlineNotifiedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'dueDate' => fn(ParseNode $n) => $o->setDueDate($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inboxThreads' => fn(ParseNode $n) => $o->setInboxThreads($n->getCollectionOfObjectValues([TaskInboxThreads::class, 'createFromDiscriminatorValue'])),
            'invoices' => fn(ParseNode $n) => $o->setInvoices($n->getCollectionOfObjectValues([TaskWithRelations_invoices::class, 'createFromDiscriminatorValue'])),
            'labels' => fn(ParseNode $n) => $o->setLabels($n->getCollectionOfObjectValues([TaskWithRelations_labels::class, 'createFromDiscriminatorValue'])),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([TaskWithRelations_metadata::class, 'createFromDiscriminatorValue'])),
            'meters' => fn(ParseNode $n) => $o->setMeters($n->getCollectionOfObjectValues([TaskWithRelations_meters::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'parent' => fn(ParseNode $n) => $o->setParent($n->getObjectValue([TaskWithRelations_parent::class, 'createFromDiscriminatorValue'])),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getEnumValue(TaskWithRelations_priority::class)),
            'products' => fn(ParseNode $n) => $o->setProducts($n->getCollectionOfObjectValues([TaskWithRelations_products::class, 'createFromDiscriminatorValue'])),
            'remindAt' => fn(ParseNode $n) => $o->setRemindAt($n->getDateTimeValue()),
            'remindByEmail' => fn(ParseNode $n) => $o->setRemindByEmail($n->getBooleanValue()),
            'remindByPush' => fn(ParseNode $n) => $o->setRemindByPush($n->getBooleanValue()),
            'remindRrule' => fn(ParseNode $n) => $o->setRemindRrule($n->getStringValue()),
            'reminderSentAt' => fn(ParseNode $n) => $o->setReminderSentAt($n->getDateTimeValue()),
            'reservations' => fn(ParseNode $n) => $o->setReservations($n->getCollectionOfObjectValues([TaskWithRelations_reservations::class, 'createFromDiscriminatorValue'])),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(TaskWithRelations_status::class)),
            'subtasks' => fn(ParseNode $n) => $o->setSubtasks($n->getCollectionOfObjectValues([TaskWithRelations_subtasks::class, 'createFromDiscriminatorValue'])),
            'terrains' => fn(ParseNode $n) => $o->setTerrains($n->getCollectionOfObjectValues([TaskWithRelations_terrains::class, 'createFromDiscriminatorValue'])),
            'threadComments' => fn(ParseNode $n) => $o->setThreadComments($n->getCollectionOfObjectValues([CommentWithCreatedBy::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'viewMemberships' => fn(ParseNode $n) => $o->setViewMemberships($n->getCollectionOfObjectValues([TaskViewTaskWithView::class, 'createFromDiscriminatorValue'])),
            'voipCalls' => fn(ParseNode $n) => $o->setVoipCalls($n->getCollectionOfObjectValues([TaskVoipCalls::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the inboxThreads property value. The inboxThreads property
     * @return array<TaskInboxThreads>|null
    */
    public function getInboxThreads(): ?array {
        return $this->inboxThreads;
    }

    /**
     * Gets the invoices property value. The invoices property
     * @return array<TaskWithRelations_invoices>|null
    */
    public function getInvoices(): ?array {
        return $this->invoices;
    }

    /**
     * Gets the labels property value. The labels property
     * @return array<TaskWithRelations_labels>|null
    */
    public function getLabels(): ?array {
        return $this->labels;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return TaskWithRelations_metadata|null
    */
    public function getMetadata(): ?TaskWithRelations_metadata {
        return $this->metadata;
    }

    /**
     * Gets the meters property value. The meters property
     * @return array<TaskWithRelations_meters>|null
    */
    public function getMeters(): ?array {
        return $this->meters;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the parent property value. The parent property
     * @return TaskWithRelations_parent|null
    */
    public function getParent(): ?TaskWithRelations_parent {
        return $this->parent;
    }

    /**
     * Gets the parentId property value. The parentId property
     * @return string|null
    */
    public function getParentId(): ?string {
        return $this->parentId;
    }

    /**
     * Gets the priority property value. The priority property
     * @return TaskWithRelations_priority|null
    */
    public function getPriority(): ?TaskWithRelations_priority {
        return $this->priority;
    }

    /**
     * Gets the products property value. The products property
     * @return array<TaskWithRelations_products>|null
    */
    public function getProducts(): ?array {
        return $this->products;
    }

    /**
     * Gets the remindAt property value. The remindAt property
     * @return DateTime|null
    */
    public function getRemindAt(): ?DateTime {
        return $this->remindAt;
    }

    /**
     * Gets the remindByEmail property value. The remindByEmail property
     * @return bool|null
    */
    public function getRemindByEmail(): ?bool {
        return $this->remindByEmail;
    }

    /**
     * Gets the remindByPush property value. The remindByPush property
     * @return bool|null
    */
    public function getRemindByPush(): ?bool {
        return $this->remindByPush;
    }

    /**
     * Gets the reminderSentAt property value. The reminderSentAt property
     * @return DateTime|null
    */
    public function getReminderSentAt(): ?DateTime {
        return $this->reminderSentAt;
    }

    /**
     * Gets the remindRrule property value. The remindRrule property
     * @return string|null
    */
    public function getRemindRrule(): ?string {
        return $this->remindRrule;
    }

    /**
     * Gets the reservations property value. The reservations property
     * @return array<TaskWithRelations_reservations>|null
    */
    public function getReservations(): ?array {
        return $this->reservations;
    }

    /**
     * Gets the sortOrder property value. The sortOrder property
     * @return float|null
    */
    public function getSortOrder(): ?float {
        return $this->sortOrder;
    }

    /**
     * Gets the status property value. The status property
     * @return TaskWithRelations_status|null
    */
    public function getStatus(): ?TaskWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the subtasks property value. The subtasks property
     * @return array<TaskWithRelations_subtasks>|null
    */
    public function getSubtasks(): ?array {
        return $this->subtasks;
    }

    /**
     * Gets the terrains property value. The terrains property
     * @return array<TaskWithRelations_terrains>|null
    */
    public function getTerrains(): ?array {
        return $this->terrains;
    }

    /**
     * Gets the threadComments property value. The threadComments property
     * @return array<CommentWithCreatedBy>|null
    */
    public function getThreadComments(): ?array {
        return $this->threadComments;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the viewMemberships property value. The viewMemberships property
     * @return array<TaskViewTaskWithView>|null
    */
    public function getViewMemberships(): ?array {
        return $this->viewMemberships;
    }

    /**
     * Gets the voipCalls property value. The voipCalls property
     * @return array<TaskVoipCalls>|null
    */
    public function getVoipCalls(): ?array {
        return $this->voipCalls;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('actionChosenAt', $this->getActionChosenAt());
        $writer->writeObjectValue('actionChosenBy', $this->getActionChosenBy());
        $writer->writeStringValue('actionChosenById', $this->getActionChosenById());
        $writer->writeStringValue('actionNote', $this->getActionNote());
        $writer->writeCollectionOfObjectValues('actions', $this->getActions());
        $writer->writeCollectionOfObjectValues('assigneeGroups', $this->getAssigneeGroups());
        $writer->writeCollectionOfObjectValues('assignees', $this->getAssignees());
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeCollectionOfObjectValues('bankAccountTransactions', $this->getBankAccountTransactions());
        $writer->writeCollectionOfObjectValues('blockedBy', $this->getBlockedBy());
        $writer->writeCollectionOfObjectValues('blocking', $this->getBlocking());
        $writer->writeObjectValue('chosenAction', $this->getChosenAction());
        $writer->writeStringValue('chosenActionId', $this->getChosenActionId());
        $writer->writeObjectValue('comment', $this->getComment());
        $writer->writeStringValue('commentId', $this->getCommentId());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeBooleanValue('completionLocked', $this->getCompletionLocked());
        $writer->writeObjectValue('_count', $this->getCount());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeCollectionOfObjectValues('customers', $this->getCustomers());
        $writer->writeDateTimeValue('deadlineNotifiedAt', $this->getDeadlineNotifiedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeDateTimeValue('dueDate', $this->getDueDate());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('inboxThreads', $this->getInboxThreads());
        $writer->writeCollectionOfObjectValues('invoices', $this->getInvoices());
        $writer->writeCollectionOfObjectValues('labels', $this->getLabels());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeCollectionOfObjectValues('meters', $this->getMeters());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('parent', $this->getParent());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeEnumValue('priority', $this->getPriority());
        $writer->writeCollectionOfObjectValues('products', $this->getProducts());
        $writer->writeDateTimeValue('remindAt', $this->getRemindAt());
        $writer->writeBooleanValue('remindByEmail', $this->getRemindByEmail());
        $writer->writeBooleanValue('remindByPush', $this->getRemindByPush());
        $writer->writeDateTimeValue('reminderSentAt', $this->getReminderSentAt());
        $writer->writeStringValue('remindRrule', $this->getRemindRrule());
        $writer->writeCollectionOfObjectValues('reservations', $this->getReservations());
        $writer->writeFloatValue('sortOrder', $this->getSortOrder());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfObjectValues('subtasks', $this->getSubtasks());
        $writer->writeCollectionOfObjectValues('terrains', $this->getTerrains());
        $writer->writeCollectionOfObjectValues('threadComments', $this->getThreadComments());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeCollectionOfObjectValues('viewMemberships', $this->getViewMemberships());
        $writer->writeCollectionOfObjectValues('voipCalls', $this->getVoipCalls());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actionChosenAt property value. The actionChosenAt property
     * @param DateTime|null $value Value to set for the actionChosenAt property.
    */
    public function setActionChosenAt(?DateTime $value): void {
        $this->actionChosenAt = $value;
    }

    /**
     * Sets the actionChosenBy property value. The actionChosenBy property
     * @param TaskWithRelations_actionChosenBy|null $value Value to set for the actionChosenBy property.
    */
    public function setActionChosenBy(?TaskWithRelations_actionChosenBy $value): void {
        $this->actionChosenBy = $value;
    }

    /**
     * Sets the actionChosenById property value. The actionChosenById property
     * @param string|null $value Value to set for the actionChosenById property.
    */
    public function setActionChosenById(?string $value): void {
        $this->actionChosenById = $value;
    }

    /**
     * Sets the actionNote property value. The actionNote property
     * @param string|null $value Value to set for the actionNote property.
    */
    public function setActionNote(?string $value): void {
        $this->actionNote = $value;
    }

    /**
     * Sets the actions property value. The actions property
     * @param array<TaskActions>|null $value Value to set for the actions property.
    */
    public function setActions(?array $value): void {
        $this->actions = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the assigneeGroups property value. The assigneeGroups property
     * @param array<TaskWithRelations_assigneeGroups>|null $value Value to set for the assigneeGroups property.
    */
    public function setAssigneeGroups(?array $value): void {
        $this->assigneeGroups = $value;
    }

    /**
     * Sets the assignees property value. The assignees property
     * @param array<User>|null $value Value to set for the assignees property.
    */
    public function setAssignees(?array $value): void {
        $this->assignees = $value;
    }

    /**
     * Sets the attachments property value. The attachments property
     * @param array<TaskWithRelations_attachments>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the bankAccountTransactions property value. The bankAccountTransactions property
     * @param array<TaskBankAccountTransactions>|null $value Value to set for the bankAccountTransactions property.
    */
    public function setBankAccountTransactions(?array $value): void {
        $this->bankAccountTransactions = $value;
    }

    /**
     * Sets the blockedBy property value. The blockedBy property
     * @param array<TaskWithRelations_blockedBy>|null $value Value to set for the blockedBy property.
    */
    public function setBlockedBy(?array $value): void {
        $this->blockedBy = $value;
    }

    /**
     * Sets the blocking property value. The blocking property
     * @param array<TaskWithRelations_blocking>|null $value Value to set for the blocking property.
    */
    public function setBlocking(?array $value): void {
        $this->blocking = $value;
    }

    /**
     * Sets the chosenAction property value. The chosenAction property
     * @param TaskWithRelations_chosenAction|null $value Value to set for the chosenAction property.
    */
    public function setChosenAction(?TaskWithRelations_chosenAction $value): void {
        $this->chosenAction = $value;
    }

    /**
     * Sets the chosenActionId property value. The chosenActionId property
     * @param string|null $value Value to set for the chosenActionId property.
    */
    public function setChosenActionId(?string $value): void {
        $this->chosenActionId = $value;
    }

    /**
     * Sets the comment property value. The comment property
     * @param TaskWithRelations_comment|null $value Value to set for the comment property.
    */
    public function setComment(?TaskWithRelations_comment $value): void {
        $this->comment = $value;
    }

    /**
     * Sets the commentId property value. The commentId property
     * @param string|null $value Value to set for the commentId property.
    */
    public function setCommentId(?string $value): void {
        $this->commentId = $value;
    }

    /**
     * Sets the completedAt property value. The completedAt property
     * @param DateTime|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?DateTime $value): void {
        $this->completedAt = $value;
    }

    /**
     * Sets the completionLocked property value. The completionLocked property
     * @param bool|null $value Value to set for the completionLocked property.
    */
    public function setCompletionLocked(?bool $value): void {
        $this->completionLocked = $value;
    }

    /**
     * Sets the _count property value. The count property
     * @param TaskWithRelations_count|null $value Value to set for the _count property.
    */
    public function setCount(?TaskWithRelations_count $value): void {
        $this->count = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. The createdBy property
     * @param TaskWithRelations_createdBy|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?TaskWithRelations_createdBy $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the createdById property value. The createdById property
     * @param string|null $value Value to set for the createdById property.
    */
    public function setCreatedById(?string $value): void {
        $this->createdById = $value;
    }

    /**
     * Sets the customers property value. The customers property
     * @param array<Customer>|null $value Value to set for the customers property.
    */
    public function setCustomers(?array $value): void {
        $this->customers = $value;
    }

    /**
     * Sets the deadlineNotifiedAt property value. The deadlineNotifiedAt property
     * @param DateTime|null $value Value to set for the deadlineNotifiedAt property.
    */
    public function setDeadlineNotifiedAt(?DateTime $value): void {
        $this->deadlineNotifiedAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the dueDate property value. The dueDate property
     * @param DateTime|null $value Value to set for the dueDate property.
    */
    public function setDueDate(?DateTime $value): void {
        $this->dueDate = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the inboxThreads property value. The inboxThreads property
     * @param array<TaskInboxThreads>|null $value Value to set for the inboxThreads property.
    */
    public function setInboxThreads(?array $value): void {
        $this->inboxThreads = $value;
    }

    /**
     * Sets the invoices property value. The invoices property
     * @param array<TaskWithRelations_invoices>|null $value Value to set for the invoices property.
    */
    public function setInvoices(?array $value): void {
        $this->invoices = $value;
    }

    /**
     * Sets the labels property value. The labels property
     * @param array<TaskWithRelations_labels>|null $value Value to set for the labels property.
    */
    public function setLabels(?array $value): void {
        $this->labels = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param TaskWithRelations_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?TaskWithRelations_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the meters property value. The meters property
     * @param array<TaskWithRelations_meters>|null $value Value to set for the meters property.
    */
    public function setMeters(?array $value): void {
        $this->meters = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the parent property value. The parent property
     * @param TaskWithRelations_parent|null $value Value to set for the parent property.
    */
    public function setParent(?TaskWithRelations_parent $value): void {
        $this->parent = $value;
    }

    /**
     * Sets the parentId property value. The parentId property
     * @param string|null $value Value to set for the parentId property.
    */
    public function setParentId(?string $value): void {
        $this->parentId = $value;
    }

    /**
     * Sets the priority property value. The priority property
     * @param TaskWithRelations_priority|null $value Value to set for the priority property.
    */
    public function setPriority(?TaskWithRelations_priority $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the products property value. The products property
     * @param array<TaskWithRelations_products>|null $value Value to set for the products property.
    */
    public function setProducts(?array $value): void {
        $this->products = $value;
    }

    /**
     * Sets the remindAt property value. The remindAt property
     * @param DateTime|null $value Value to set for the remindAt property.
    */
    public function setRemindAt(?DateTime $value): void {
        $this->remindAt = $value;
    }

    /**
     * Sets the remindByEmail property value. The remindByEmail property
     * @param bool|null $value Value to set for the remindByEmail property.
    */
    public function setRemindByEmail(?bool $value): void {
        $this->remindByEmail = $value;
    }

    /**
     * Sets the remindByPush property value. The remindByPush property
     * @param bool|null $value Value to set for the remindByPush property.
    */
    public function setRemindByPush(?bool $value): void {
        $this->remindByPush = $value;
    }

    /**
     * Sets the reminderSentAt property value. The reminderSentAt property
     * @param DateTime|null $value Value to set for the reminderSentAt property.
    */
    public function setReminderSentAt(?DateTime $value): void {
        $this->reminderSentAt = $value;
    }

    /**
     * Sets the remindRrule property value. The remindRrule property
     * @param string|null $value Value to set for the remindRrule property.
    */
    public function setRemindRrule(?string $value): void {
        $this->remindRrule = $value;
    }

    /**
     * Sets the reservations property value. The reservations property
     * @param array<TaskWithRelations_reservations>|null $value Value to set for the reservations property.
    */
    public function setReservations(?array $value): void {
        $this->reservations = $value;
    }

    /**
     * Sets the sortOrder property value. The sortOrder property
     * @param float|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?float $value): void {
        $this->sortOrder = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param TaskWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?TaskWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subtasks property value. The subtasks property
     * @param array<TaskWithRelations_subtasks>|null $value Value to set for the subtasks property.
    */
    public function setSubtasks(?array $value): void {
        $this->subtasks = $value;
    }

    /**
     * Sets the terrains property value. The terrains property
     * @param array<TaskWithRelations_terrains>|null $value Value to set for the terrains property.
    */
    public function setTerrains(?array $value): void {
        $this->terrains = $value;
    }

    /**
     * Sets the threadComments property value. The threadComments property
     * @param array<CommentWithCreatedBy>|null $value Value to set for the threadComments property.
    */
    public function setThreadComments(?array $value): void {
        $this->threadComments = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the viewMemberships property value. The viewMemberships property
     * @param array<TaskViewTaskWithView>|null $value Value to set for the viewMemberships property.
    */
    public function setViewMemberships(?array $value): void {
        $this->viewMemberships = $value;
    }

    /**
     * Sets the voipCalls property value. The voipCalls property
     * @param array<TaskVoipCalls>|null $value Value to set for the voipCalls property.
    */
    public function setVoipCalls(?array $value): void {
        $this->voipCalls = $value;
    }

    /**
     * Gets the customFields property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCustomFields(): mixed {
        return $this->additionalData['customFields'] ?? null;
    }

    /**
     * Sets the customFields property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the customFields property.
    */
    public function setCustomFields(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['customFields'] = $value;
    }

}
