<?php

namespace Tillor\Generated\Orgs\Item\Tasks;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class TasksPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<TasksPostRequestBody_actions>|null $actions The actions property
    */
    private ?array $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $assigneeGroupIds The assigneeGroupIds property
    */
    private ?array $assigneeGroupIds = null;
    
    /**
     * @var array<string>|null $assigneeIds The assigneeIds property
    */
    private ?array $assigneeIds = null;
    
    /**
     * @var array<string>|null $attachmentIds The attachmentIds property
    */
    private ?array $attachmentIds = null;
    
    /**
     * @var array<string>|null $bankAccountTransactionIds The bankAccountTransactionIds property
    */
    private ?array $bankAccountTransactionIds = null;
    
    /**
     * @var array<string>|null $blockedByIds The blockedByIds property
    */
    private ?array $blockedByIds = null;
    
    /**
     * @var array<string>|null $blockingIds The blockingIds property
    */
    private ?array $blockingIds = null;
    
    /**
     * @var TasksPostRequestBody_commentId|null $commentId The commentId property
    */
    private ?TasksPostRequestBody_commentId $commentId = null;
    
    /**
     * @var array<string>|null $customerIds The customerIds property
    */
    private ?array $customerIds = null;
    
    /**
     * @var TasksPostRequestBody_customFields|null $customFields The customFields property
    */
    private ?TasksPostRequestBody_customFields $customFields = null;
    
    /**
     * @var TasksPostRequestBody_description|null $description The description property
    */
    private ?TasksPostRequestBody_description $description = null;
    
    /**
     * @var TasksPostRequestBody_dueDate|null $dueDate The dueDate property
    */
    private ?TasksPostRequestBody_dueDate $dueDate = null;
    
    /**
     * @var array<string>|null $inboxThreadIds The inboxThreadIds property
    */
    private ?array $inboxThreadIds = null;
    
    /**
     * @var array<string>|null $invoiceIds The invoiceIds property
    */
    private ?array $invoiceIds = null;
    
    /**
     * @var array<string>|null $labelIds The labelIds property
    */
    private ?array $labelIds = null;
    
    /**
     * @var TasksPostRequestBody_laneId|null $laneId The laneId property
    */
    private ?TasksPostRequestBody_laneId $laneId = null;
    
    /**
     * @var TasksPostRequestBody_metadata|null $metadata The metadata property
    */
    private ?TasksPostRequestBody_metadata $metadata = null;
    
    /**
     * @var array<string>|null $meterIds The meterIds property
    */
    private ?array $meterIds = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $parentId The parentId property
    */
    private ?string $parentId = null;
    
    /**
     * @var TasksPostRequestBody_priority|null $priority The priority property
    */
    private ?TasksPostRequestBody_priority $priority = null;
    
    /**
     * @var array<string>|null $productIds The productIds property
    */
    private ?array $productIds = null;
    
    /**
     * @var TasksPostRequestBody_remindAt|null $remindAt The remindAt property
    */
    private ?TasksPostRequestBody_remindAt $remindAt = null;
    
    /**
     * @var bool|null $remindByEmail The remindByEmail property
    */
    private ?bool $remindByEmail = null;
    
    /**
     * @var bool|null $remindByPush The remindByPush property
    */
    private ?bool $remindByPush = null;
    
    /**
     * @var TasksPostRequestBody_remindRrule|null $remindRrule The remindRrule property
    */
    private ?TasksPostRequestBody_remindRrule $remindRrule = null;
    
    /**
     * @var array<string>|null $reservationIds The reservationIds property
    */
    private ?array $reservationIds = null;
    
    /**
     * @var TasksPostRequestBody_status|null $status The status property
    */
    private ?TasksPostRequestBody_status $status = null;
    
    /**
     * @var array<TasksPostRequestBody_subtasks>|null $subtasks The subtasks property
    */
    private ?array $subtasks = null;
    
    /**
     * @var array<string>|null $terrainIds The terrainIds property
    */
    private ?array $terrainIds = null;
    
    /**
     * @var array<string>|null $viewIds The viewIds property
    */
    private ?array $viewIds = null;
    
    /**
     * @var array<string>|null $voipCallIds The voipCallIds property
    */
    private ?array $voipCallIds = null;
    
    /**
     * Instantiates a new TasksPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TasksPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TasksPostRequestBody {
        return new TasksPostRequestBody();
    }

    /**
     * Gets the actions property value. The actions property
     * @return array<TasksPostRequestBody_actions>|null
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
     * Gets the assigneeGroupIds property value. The assigneeGroupIds property
     * @return array<string>|null
    */
    public function getAssigneeGroupIds(): ?array {
        return $this->assigneeGroupIds;
    }

    /**
     * Gets the assigneeIds property value. The assigneeIds property
     * @return array<string>|null
    */
    public function getAssigneeIds(): ?array {
        return $this->assigneeIds;
    }

    /**
     * Gets the attachmentIds property value. The attachmentIds property
     * @return array<string>|null
    */
    public function getAttachmentIds(): ?array {
        return $this->attachmentIds;
    }

    /**
     * Gets the bankAccountTransactionIds property value. The bankAccountTransactionIds property
     * @return array<string>|null
    */
    public function getBankAccountTransactionIds(): ?array {
        return $this->bankAccountTransactionIds;
    }

    /**
     * Gets the blockedByIds property value. The blockedByIds property
     * @return array<string>|null
    */
    public function getBlockedByIds(): ?array {
        return $this->blockedByIds;
    }

    /**
     * Gets the blockingIds property value. The blockingIds property
     * @return array<string>|null
    */
    public function getBlockingIds(): ?array {
        return $this->blockingIds;
    }

    /**
     * Gets the commentId property value. The commentId property
     * @return TasksPostRequestBody_commentId|null
    */
    public function getCommentId(): ?TasksPostRequestBody_commentId {
        return $this->commentId;
    }

    /**
     * Gets the customerIds property value. The customerIds property
     * @return array<string>|null
    */
    public function getCustomerIds(): ?array {
        return $this->customerIds;
    }

    /**
     * Gets the customFields property value. The customFields property
     * @return TasksPostRequestBody_customFields|null
    */
    public function getCustomFields(): ?TasksPostRequestBody_customFields {
        return $this->customFields;
    }

    /**
     * Gets the description property value. The description property
     * @return TasksPostRequestBody_description|null
    */
    public function getDescription(): ?TasksPostRequestBody_description {
        return $this->description;
    }

    /**
     * Gets the dueDate property value. The dueDate property
     * @return TasksPostRequestBody_dueDate|null
    */
    public function getDueDate(): ?TasksPostRequestBody_dueDate {
        return $this->dueDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actions' => fn(ParseNode $n) => $o->setActions($n->getCollectionOfObjectValues([TasksPostRequestBody_actions::class, 'createFromDiscriminatorValue'])),
            'assigneeGroupIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAssigneeGroupIds($val);
            },
            'assigneeIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAssigneeIds($val);
            },
            'attachmentIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAttachmentIds($val);
            },
            'bankAccountTransactionIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setBankAccountTransactionIds($val);
            },
            'blockedByIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setBlockedByIds($val);
            },
            'blockingIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setBlockingIds($val);
            },
            'commentId' => fn(ParseNode $n) => $o->setCommentId($n->getObjectValue([TasksPostRequestBody_commentId::class, 'createFromDiscriminatorValue'])),
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([TasksPostRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'customerIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCustomerIds($val);
            },
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([TasksPostRequestBody_description::class, 'createFromDiscriminatorValue'])),
            'dueDate' => fn(ParseNode $n) => $o->setDueDate($n->getObjectValue([TasksPostRequestBody_dueDate::class, 'createFromDiscriminatorValue'])),
            'inboxThreadIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setInboxThreadIds($val);
            },
            'invoiceIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setInvoiceIds($val);
            },
            'labelIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setLabelIds($val);
            },
            'laneId' => fn(ParseNode $n) => $o->setLaneId($n->getObjectValue([TasksPostRequestBody_laneId::class, 'createFromDiscriminatorValue'])),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([TasksPostRequestBody_metadata::class, 'createFromDiscriminatorValue'])),
            'meterIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setMeterIds($val);
            },
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getEnumValue(TasksPostRequestBody_priority::class)),
            'productIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setProductIds($val);
            },
            'remindAt' => fn(ParseNode $n) => $o->setRemindAt($n->getObjectValue([TasksPostRequestBody_remindAt::class, 'createFromDiscriminatorValue'])),
            'remindByEmail' => fn(ParseNode $n) => $o->setRemindByEmail($n->getBooleanValue()),
            'remindByPush' => fn(ParseNode $n) => $o->setRemindByPush($n->getBooleanValue()),
            'remindRrule' => fn(ParseNode $n) => $o->setRemindRrule($n->getObjectValue([TasksPostRequestBody_remindRrule::class, 'createFromDiscriminatorValue'])),
            'reservationIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setReservationIds($val);
            },
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(TasksPostRequestBody_status::class)),
            'subtasks' => fn(ParseNode $n) => $o->setSubtasks($n->getCollectionOfObjectValues([TasksPostRequestBody_subtasks::class, 'createFromDiscriminatorValue'])),
            'terrainIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTerrainIds($val);
            },
            'viewIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setViewIds($val);
            },
            'voipCallIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setVoipCallIds($val);
            },
        ];
    }

    /**
     * Gets the inboxThreadIds property value. The inboxThreadIds property
     * @return array<string>|null
    */
    public function getInboxThreadIds(): ?array {
        return $this->inboxThreadIds;
    }

    /**
     * Gets the invoiceIds property value. The invoiceIds property
     * @return array<string>|null
    */
    public function getInvoiceIds(): ?array {
        return $this->invoiceIds;
    }

    /**
     * Gets the labelIds property value. The labelIds property
     * @return array<string>|null
    */
    public function getLabelIds(): ?array {
        return $this->labelIds;
    }

    /**
     * Gets the laneId property value. The laneId property
     * @return TasksPostRequestBody_laneId|null
    */
    public function getLaneId(): ?TasksPostRequestBody_laneId {
        return $this->laneId;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return TasksPostRequestBody_metadata|null
    */
    public function getMetadata(): ?TasksPostRequestBody_metadata {
        return $this->metadata;
    }

    /**
     * Gets the meterIds property value. The meterIds property
     * @return array<string>|null
    */
    public function getMeterIds(): ?array {
        return $this->meterIds;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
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
     * @return TasksPostRequestBody_priority|null
    */
    public function getPriority(): ?TasksPostRequestBody_priority {
        return $this->priority;
    }

    /**
     * Gets the productIds property value. The productIds property
     * @return array<string>|null
    */
    public function getProductIds(): ?array {
        return $this->productIds;
    }

    /**
     * Gets the remindAt property value. The remindAt property
     * @return TasksPostRequestBody_remindAt|null
    */
    public function getRemindAt(): ?TasksPostRequestBody_remindAt {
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
     * Gets the remindRrule property value. The remindRrule property
     * @return TasksPostRequestBody_remindRrule|null
    */
    public function getRemindRrule(): ?TasksPostRequestBody_remindRrule {
        return $this->remindRrule;
    }

    /**
     * Gets the reservationIds property value. The reservationIds property
     * @return array<string>|null
    */
    public function getReservationIds(): ?array {
        return $this->reservationIds;
    }

    /**
     * Gets the status property value. The status property
     * @return TasksPostRequestBody_status|null
    */
    public function getStatus(): ?TasksPostRequestBody_status {
        return $this->status;
    }

    /**
     * Gets the subtasks property value. The subtasks property
     * @return array<TasksPostRequestBody_subtasks>|null
    */
    public function getSubtasks(): ?array {
        return $this->subtasks;
    }

    /**
     * Gets the terrainIds property value. The terrainIds property
     * @return array<string>|null
    */
    public function getTerrainIds(): ?array {
        return $this->terrainIds;
    }

    /**
     * Gets the viewIds property value. The viewIds property
     * @return array<string>|null
    */
    public function getViewIds(): ?array {
        return $this->viewIds;
    }

    /**
     * Gets the voipCallIds property value. The voipCallIds property
     * @return array<string>|null
    */
    public function getVoipCallIds(): ?array {
        return $this->voipCallIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('actions', $this->getActions());
        $writer->writeCollectionOfPrimitiveValues('assigneeGroupIds', $this->getAssigneeGroupIds());
        $writer->writeCollectionOfPrimitiveValues('assigneeIds', $this->getAssigneeIds());
        $writer->writeCollectionOfPrimitiveValues('attachmentIds', $this->getAttachmentIds());
        $writer->writeCollectionOfPrimitiveValues('bankAccountTransactionIds', $this->getBankAccountTransactionIds());
        $writer->writeCollectionOfPrimitiveValues('blockedByIds', $this->getBlockedByIds());
        $writer->writeCollectionOfPrimitiveValues('blockingIds', $this->getBlockingIds());
        $writer->writeObjectValue('commentId', $this->getCommentId());
        $writer->writeCollectionOfPrimitiveValues('customerIds', $this->getCustomerIds());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeObjectValue('dueDate', $this->getDueDate());
        $writer->writeCollectionOfPrimitiveValues('inboxThreadIds', $this->getInboxThreadIds());
        $writer->writeCollectionOfPrimitiveValues('invoiceIds', $this->getInvoiceIds());
        $writer->writeCollectionOfPrimitiveValues('labelIds', $this->getLabelIds());
        $writer->writeObjectValue('laneId', $this->getLaneId());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeCollectionOfPrimitiveValues('meterIds', $this->getMeterIds());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeEnumValue('priority', $this->getPriority());
        $writer->writeCollectionOfPrimitiveValues('productIds', $this->getProductIds());
        $writer->writeObjectValue('remindAt', $this->getRemindAt());
        $writer->writeBooleanValue('remindByEmail', $this->getRemindByEmail());
        $writer->writeBooleanValue('remindByPush', $this->getRemindByPush());
        $writer->writeObjectValue('remindRrule', $this->getRemindRrule());
        $writer->writeCollectionOfPrimitiveValues('reservationIds', $this->getReservationIds());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfObjectValues('subtasks', $this->getSubtasks());
        $writer->writeCollectionOfPrimitiveValues('terrainIds', $this->getTerrainIds());
        $writer->writeCollectionOfPrimitiveValues('viewIds', $this->getViewIds());
        $writer->writeCollectionOfPrimitiveValues('voipCallIds', $this->getVoipCallIds());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actions property value. The actions property
     * @param array<TasksPostRequestBody_actions>|null $value Value to set for the actions property.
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
     * Sets the assigneeGroupIds property value. The assigneeGroupIds property
     * @param array<string>|null $value Value to set for the assigneeGroupIds property.
    */
    public function setAssigneeGroupIds(?array $value): void {
        $this->assigneeGroupIds = $value;
    }

    /**
     * Sets the assigneeIds property value. The assigneeIds property
     * @param array<string>|null $value Value to set for the assigneeIds property.
    */
    public function setAssigneeIds(?array $value): void {
        $this->assigneeIds = $value;
    }

    /**
     * Sets the attachmentIds property value. The attachmentIds property
     * @param array<string>|null $value Value to set for the attachmentIds property.
    */
    public function setAttachmentIds(?array $value): void {
        $this->attachmentIds = $value;
    }

    /**
     * Sets the bankAccountTransactionIds property value. The bankAccountTransactionIds property
     * @param array<string>|null $value Value to set for the bankAccountTransactionIds property.
    */
    public function setBankAccountTransactionIds(?array $value): void {
        $this->bankAccountTransactionIds = $value;
    }

    /**
     * Sets the blockedByIds property value. The blockedByIds property
     * @param array<string>|null $value Value to set for the blockedByIds property.
    */
    public function setBlockedByIds(?array $value): void {
        $this->blockedByIds = $value;
    }

    /**
     * Sets the blockingIds property value. The blockingIds property
     * @param array<string>|null $value Value to set for the blockingIds property.
    */
    public function setBlockingIds(?array $value): void {
        $this->blockingIds = $value;
    }

    /**
     * Sets the commentId property value. The commentId property
     * @param TasksPostRequestBody_commentId|null $value Value to set for the commentId property.
    */
    public function setCommentId(?TasksPostRequestBody_commentId $value): void {
        $this->commentId = $value;
    }

    /**
     * Sets the customerIds property value. The customerIds property
     * @param array<string>|null $value Value to set for the customerIds property.
    */
    public function setCustomerIds(?array $value): void {
        $this->customerIds = $value;
    }

    /**
     * Sets the customFields property value. The customFields property
     * @param TasksPostRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?TasksPostRequestBody_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param TasksPostRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?TasksPostRequestBody_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the dueDate property value. The dueDate property
     * @param TasksPostRequestBody_dueDate|null $value Value to set for the dueDate property.
    */
    public function setDueDate(?TasksPostRequestBody_dueDate $value): void {
        $this->dueDate = $value;
    }

    /**
     * Sets the inboxThreadIds property value. The inboxThreadIds property
     * @param array<string>|null $value Value to set for the inboxThreadIds property.
    */
    public function setInboxThreadIds(?array $value): void {
        $this->inboxThreadIds = $value;
    }

    /**
     * Sets the invoiceIds property value. The invoiceIds property
     * @param array<string>|null $value Value to set for the invoiceIds property.
    */
    public function setInvoiceIds(?array $value): void {
        $this->invoiceIds = $value;
    }

    /**
     * Sets the labelIds property value. The labelIds property
     * @param array<string>|null $value Value to set for the labelIds property.
    */
    public function setLabelIds(?array $value): void {
        $this->labelIds = $value;
    }

    /**
     * Sets the laneId property value. The laneId property
     * @param TasksPostRequestBody_laneId|null $value Value to set for the laneId property.
    */
    public function setLaneId(?TasksPostRequestBody_laneId $value): void {
        $this->laneId = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param TasksPostRequestBody_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?TasksPostRequestBody_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the meterIds property value. The meterIds property
     * @param array<string>|null $value Value to set for the meterIds property.
    */
    public function setMeterIds(?array $value): void {
        $this->meterIds = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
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
     * @param TasksPostRequestBody_priority|null $value Value to set for the priority property.
    */
    public function setPriority(?TasksPostRequestBody_priority $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the productIds property value. The productIds property
     * @param array<string>|null $value Value to set for the productIds property.
    */
    public function setProductIds(?array $value): void {
        $this->productIds = $value;
    }

    /**
     * Sets the remindAt property value. The remindAt property
     * @param TasksPostRequestBody_remindAt|null $value Value to set for the remindAt property.
    */
    public function setRemindAt(?TasksPostRequestBody_remindAt $value): void {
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
     * Sets the remindRrule property value. The remindRrule property
     * @param TasksPostRequestBody_remindRrule|null $value Value to set for the remindRrule property.
    */
    public function setRemindRrule(?TasksPostRequestBody_remindRrule $value): void {
        $this->remindRrule = $value;
    }

    /**
     * Sets the reservationIds property value. The reservationIds property
     * @param array<string>|null $value Value to set for the reservationIds property.
    */
    public function setReservationIds(?array $value): void {
        $this->reservationIds = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param TasksPostRequestBody_status|null $value Value to set for the status property.
    */
    public function setStatus(?TasksPostRequestBody_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subtasks property value. The subtasks property
     * @param array<TasksPostRequestBody_subtasks>|null $value Value to set for the subtasks property.
    */
    public function setSubtasks(?array $value): void {
        $this->subtasks = $value;
    }

    /**
     * Sets the terrainIds property value. The terrainIds property
     * @param array<string>|null $value Value to set for the terrainIds property.
    */
    public function setTerrainIds(?array $value): void {
        $this->terrainIds = $value;
    }

    /**
     * Sets the viewIds property value. The viewIds property
     * @param array<string>|null $value Value to set for the viewIds property.
    */
    public function setViewIds(?array $value): void {
        $this->viewIds = $value;
    }

    /**
     * Sets the voipCallIds property value. The voipCallIds property
     * @param array<string>|null $value Value to set for the voipCallIds property.
    */
    public function setVoipCallIds(?array $value): void {
        $this->voipCallIds = $value;
    }

}
