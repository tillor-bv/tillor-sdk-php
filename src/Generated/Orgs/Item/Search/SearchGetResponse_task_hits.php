<?php

namespace Tillor\Generated\Orgs\Item\Search;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SearchGetResponse_task_hits implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var DateTime|null $actionChosenAt The actionChosenAt property
    */
    private ?DateTime $actionChosenAt = null;
    
    /**
     * @var string|null $actionChosenById The actionChosenById property
    */
    private ?string $actionChosenById = null;
    
    /**
     * @var string|null $actionNote The actionNote property
    */
    private ?string $actionNote = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $chosenActionId The chosenActionId property
    */
    private ?string $chosenActionId = null;
    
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
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdById The createdById property
    */
    private ?string $createdById = null;
    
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
     * @var SearchGetResponse_task_hits_metadata|null $metadata The metadata property
    */
    private ?SearchGetResponse_task_hits_metadata $metadata = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $parentId The parentId property
    */
    private ?string $parentId = null;
    
    /**
     * @var SearchGetResponse_task_hits_priority|null $priority The priority property
    */
    private ?SearchGetResponse_task_hits_priority $priority = null;
    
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
     * @var float|null $score The score property
    */
    private ?float $score = null;
    
    /**
     * @var float|null $sortOrder The sortOrder property
    */
    private ?float $sortOrder = null;
    
    /**
     * @var SearchGetResponse_task_hits_status|null $status The status property
    */
    private ?SearchGetResponse_task_hits_status $status = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new SearchGetResponse_task_hits and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_task_hits
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_task_hits {
        return new SearchGetResponse_task_hits();
    }

    /**
     * Gets the actionChosenAt property value. The actionChosenAt property
     * @return DateTime|null
    */
    public function getActionChosenAt(): ?DateTime {
        return $this->actionChosenAt;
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
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the chosenActionId property value. The chosenActionId property
     * @return string|null
    */
    public function getChosenActionId(): ?string {
        return $this->chosenActionId;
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
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdById property value. The createdById property
     * @return string|null
    */
    public function getCreatedById(): ?string {
        return $this->createdById;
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
            'actionChosenById' => fn(ParseNode $n) => $o->setActionChosenById($n->getStringValue()),
            'actionNote' => fn(ParseNode $n) => $o->setActionNote($n->getStringValue()),
            'chosenActionId' => fn(ParseNode $n) => $o->setChosenActionId($n->getStringValue()),
            'commentId' => fn(ParseNode $n) => $o->setCommentId($n->getStringValue()),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'completionLocked' => fn(ParseNode $n) => $o->setCompletionLocked($n->getBooleanValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdById' => fn(ParseNode $n) => $o->setCreatedById($n->getStringValue()),
            'deadlineNotifiedAt' => fn(ParseNode $n) => $o->setDeadlineNotifiedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'dueDate' => fn(ParseNode $n) => $o->setDueDate($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([SearchGetResponse_task_hits_metadata::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getEnumValue(SearchGetResponse_task_hits_priority::class)),
            'remindAt' => fn(ParseNode $n) => $o->setRemindAt($n->getDateTimeValue()),
            'remindByEmail' => fn(ParseNode $n) => $o->setRemindByEmail($n->getBooleanValue()),
            'remindByPush' => fn(ParseNode $n) => $o->setRemindByPush($n->getBooleanValue()),
            'remindRrule' => fn(ParseNode $n) => $o->setRemindRrule($n->getStringValue()),
            'reminderSentAt' => fn(ParseNode $n) => $o->setReminderSentAt($n->getDateTimeValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SearchGetResponse_task_hits_status::class)),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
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
     * Gets the metadata property value. The metadata property
     * @return SearchGetResponse_task_hits_metadata|null
    */
    public function getMetadata(): ?SearchGetResponse_task_hits_metadata {
        return $this->metadata;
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
     * @return SearchGetResponse_task_hits_priority|null
    */
    public function getPriority(): ?SearchGetResponse_task_hits_priority {
        return $this->priority;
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
     * Gets the score property value. The score property
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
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
     * @return SearchGetResponse_task_hits_status|null
    */
    public function getStatus(): ?SearchGetResponse_task_hits_status {
        return $this->status;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('actionChosenAt', $this->getActionChosenAt());
        $writer->writeStringValue('actionChosenById', $this->getActionChosenById());
        $writer->writeStringValue('actionNote', $this->getActionNote());
        $writer->writeStringValue('chosenActionId', $this->getChosenActionId());
        $writer->writeStringValue('commentId', $this->getCommentId());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeBooleanValue('completionLocked', $this->getCompletionLocked());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdById', $this->getCreatedById());
        $writer->writeDateTimeValue('deadlineNotifiedAt', $this->getDeadlineNotifiedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeDateTimeValue('dueDate', $this->getDueDate());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeEnumValue('priority', $this->getPriority());
        $writer->writeDateTimeValue('remindAt', $this->getRemindAt());
        $writer->writeBooleanValue('remindByEmail', $this->getRemindByEmail());
        $writer->writeBooleanValue('remindByPush', $this->getRemindByPush());
        $writer->writeDateTimeValue('reminderSentAt', $this->getReminderSentAt());
        $writer->writeStringValue('remindRrule', $this->getRemindRrule());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeFloatValue('sortOrder', $this->getSortOrder());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the chosenActionId property value. The chosenActionId property
     * @param string|null $value Value to set for the chosenActionId property.
    */
    public function setChosenActionId(?string $value): void {
        $this->chosenActionId = $value;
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdById property value. The createdById property
     * @param string|null $value Value to set for the createdById property.
    */
    public function setCreatedById(?string $value): void {
        $this->createdById = $value;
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
     * Sets the metadata property value. The metadata property
     * @param SearchGetResponse_task_hits_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?SearchGetResponse_task_hits_metadata $value): void {
        $this->metadata = $value;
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
     * @param SearchGetResponse_task_hits_priority|null $value Value to set for the priority property.
    */
    public function setPriority(?SearchGetResponse_task_hits_priority $value): void {
        $this->priority = $value;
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
     * Sets the score property value. The score property
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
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
     * @param SearchGetResponse_task_hits_status|null $value Value to set for the status property.
    */
    public function setStatus(?SearchGetResponse_task_hits_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
