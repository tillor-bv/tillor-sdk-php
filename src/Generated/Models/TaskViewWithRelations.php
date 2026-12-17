<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskViewWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var string|null $color The color property
    */
    private ?string $color = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var TaskViewWithRelations_definition|null $definition The definition property
    */
    private ?TaskViewWithRelations_definition $definition = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var array<TaskViewWithRelations_follows>|null $follows Only in the response when the request has `include=follows`.
    */
    private ?array $follows = null;
    
    /**
     * @var string|null $icon The icon property
    */
    private ?string $icon = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var TaskViewWithRelations_kind|null $kind The kind property
    */
    private ?TaskViewWithRelations_kind $kind = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var TaskViewWithRelations_owner|null $owner Only in the response when the request has `include=owner`.
    */
    private ?TaskViewWithRelations_owner $owner = null;
    
    /**
     * @var string|null $ownerId The ownerId property
    */
    private ?string $ownerId = null;
    
    /**
     * @var TaskViewWithRelations_scope|null $scope The scope property
    */
    private ?TaskViewWithRelations_scope $scope = null;
    
    /**
     * @var array<User>|null $sharedWith Only in the response when the request has `include=sharedWith`.
    */
    private ?array $sharedWith = null;
    
    /**
     * @var array<TaskViewWithRelations_sharedWithGroups>|null $sharedWithGroups Only in the response when the request has `include=sharedWithGroups`.
    */
    private ?array $sharedWithGroups = null;
    
    /**
     * @var array<TaskShare>|null $shares Only in the response when the request has `include=shares`.
    */
    private ?array $shares = null;
    
    /**
     * @var float|null $sortOrder The sortOrder property
    */
    private ?float $sortOrder = null;
    
    /**
     * @var array<TaskViewWithRelations_tasks>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var array<TaskViewWithRelations_userStates>|null $userStates Only in the response when the request has `include=userStates`.
    */
    private ?array $userStates = null;
    
    /**
     * Instantiates a new TaskViewWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskViewWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskViewWithRelations {
        return new TaskViewWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the color property value. The color property
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the definition property value. The definition property
     * @return TaskViewWithRelations_definition|null
    */
    public function getDefinition(): ?TaskViewWithRelations_definition {
        return $this->definition;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'definition' => fn(ParseNode $n) => $o->setDefinition($n->getObjectValue([TaskViewWithRelations_definition::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'follows' => fn(ParseNode $n) => $o->setFollows($n->getCollectionOfObjectValues([TaskViewWithRelations_follows::class, 'createFromDiscriminatorValue'])),
            'icon' => fn(ParseNode $n) => $o->setIcon($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(TaskViewWithRelations_kind::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'owner' => fn(ParseNode $n) => $o->setOwner($n->getObjectValue([TaskViewWithRelations_owner::class, 'createFromDiscriminatorValue'])),
            'ownerId' => fn(ParseNode $n) => $o->setOwnerId($n->getStringValue()),
            'scope' => fn(ParseNode $n) => $o->setScope($n->getEnumValue(TaskViewWithRelations_scope::class)),
            'sharedWith' => fn(ParseNode $n) => $o->setSharedWith($n->getCollectionOfObjectValues([User::class, 'createFromDiscriminatorValue'])),
            'sharedWithGroups' => fn(ParseNode $n) => $o->setSharedWithGroups($n->getCollectionOfObjectValues([TaskViewWithRelations_sharedWithGroups::class, 'createFromDiscriminatorValue'])),
            'shares' => fn(ParseNode $n) => $o->setShares($n->getCollectionOfObjectValues([TaskShare::class, 'createFromDiscriminatorValue'])),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getFloatValue()),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([TaskViewWithRelations_tasks::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'userStates' => fn(ParseNode $n) => $o->setUserStates($n->getCollectionOfObjectValues([TaskViewWithRelations_userStates::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the follows property value. Only in the response when the request has `include=follows`.
     * @return array<TaskViewWithRelations_follows>|null
    */
    public function getFollows(): ?array {
        return $this->follows;
    }

    /**
     * Gets the icon property value. The icon property
     * @return string|null
    */
    public function getIcon(): ?string {
        return $this->icon;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return TaskViewWithRelations_kind|null
    */
    public function getKind(): ?TaskViewWithRelations_kind {
        return $this->kind;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the owner property value. Only in the response when the request has `include=owner`.
     * @return TaskViewWithRelations_owner|null
    */
    public function getOwner(): ?TaskViewWithRelations_owner {
        return $this->owner;
    }

    /**
     * Gets the ownerId property value. The ownerId property
     * @return string|null
    */
    public function getOwnerId(): ?string {
        return $this->ownerId;
    }

    /**
     * Gets the scope property value. The scope property
     * @return TaskViewWithRelations_scope|null
    */
    public function getScope(): ?TaskViewWithRelations_scope {
        return $this->scope;
    }

    /**
     * Gets the sharedWith property value. Only in the response when the request has `include=sharedWith`.
     * @return array<User>|null
    */
    public function getSharedWith(): ?array {
        return $this->sharedWith;
    }

    /**
     * Gets the sharedWithGroups property value. Only in the response when the request has `include=sharedWithGroups`.
     * @return array<TaskViewWithRelations_sharedWithGroups>|null
    */
    public function getSharedWithGroups(): ?array {
        return $this->sharedWithGroups;
    }

    /**
     * Gets the shares property value. Only in the response when the request has `include=shares`.
     * @return array<TaskShare>|null
    */
    public function getShares(): ?array {
        return $this->shares;
    }

    /**
     * Gets the sortOrder property value. The sortOrder property
     * @return float|null
    */
    public function getSortOrder(): ?float {
        return $this->sortOrder;
    }

    /**
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<TaskViewWithRelations_tasks>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the userStates property value. Only in the response when the request has `include=userStates`.
     * @return array<TaskViewWithRelations_userStates>|null
    */
    public function getUserStates(): ?array {
        return $this->userStates;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('definition', $this->getDefinition());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeCollectionOfObjectValues('follows', $this->getFollows());
        $writer->writeStringValue('icon', $this->getIcon());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('owner', $this->getOwner());
        $writer->writeStringValue('ownerId', $this->getOwnerId());
        $writer->writeEnumValue('scope', $this->getScope());
        $writer->writeCollectionOfObjectValues('sharedWith', $this->getSharedWith());
        $writer->writeCollectionOfObjectValues('sharedWithGroups', $this->getSharedWithGroups());
        $writer->writeCollectionOfObjectValues('shares', $this->getShares());
        $writer->writeFloatValue('sortOrder', $this->getSortOrder());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeCollectionOfObjectValues('userStates', $this->getUserStates());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the color property value. The color property
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the definition property value. The definition property
     * @param TaskViewWithRelations_definition|null $value Value to set for the definition property.
    */
    public function setDefinition(?TaskViewWithRelations_definition $value): void {
        $this->definition = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the follows property value. Only in the response when the request has `include=follows`.
     * @param array<TaskViewWithRelations_follows>|null $value Value to set for the follows property.
    */
    public function setFollows(?array $value): void {
        $this->follows = $value;
    }

    /**
     * Sets the icon property value. The icon property
     * @param string|null $value Value to set for the icon property.
    */
    public function setIcon(?string $value): void {
        $this->icon = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param TaskViewWithRelations_kind|null $value Value to set for the kind property.
    */
    public function setKind(?TaskViewWithRelations_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the owner property value. Only in the response when the request has `include=owner`.
     * @param TaskViewWithRelations_owner|null $value Value to set for the owner property.
    */
    public function setOwner(?TaskViewWithRelations_owner $value): void {
        $this->owner = $value;
    }

    /**
     * Sets the ownerId property value. The ownerId property
     * @param string|null $value Value to set for the ownerId property.
    */
    public function setOwnerId(?string $value): void {
        $this->ownerId = $value;
    }

    /**
     * Sets the scope property value. The scope property
     * @param TaskViewWithRelations_scope|null $value Value to set for the scope property.
    */
    public function setScope(?TaskViewWithRelations_scope $value): void {
        $this->scope = $value;
    }

    /**
     * Sets the sharedWith property value. Only in the response when the request has `include=sharedWith`.
     * @param array<User>|null $value Value to set for the sharedWith property.
    */
    public function setSharedWith(?array $value): void {
        $this->sharedWith = $value;
    }

    /**
     * Sets the sharedWithGroups property value. Only in the response when the request has `include=sharedWithGroups`.
     * @param array<TaskViewWithRelations_sharedWithGroups>|null $value Value to set for the sharedWithGroups property.
    */
    public function setSharedWithGroups(?array $value): void {
        $this->sharedWithGroups = $value;
    }

    /**
     * Sets the shares property value. Only in the response when the request has `include=shares`.
     * @param array<TaskShare>|null $value Value to set for the shares property.
    */
    public function setShares(?array $value): void {
        $this->shares = $value;
    }

    /**
     * Sets the sortOrder property value. The sortOrder property
     * @param float|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?float $value): void {
        $this->sortOrder = $value;
    }

    /**
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<TaskViewWithRelations_tasks>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the userStates property value. Only in the response when the request has `include=userStates`.
     * @param array<TaskViewWithRelations_userStates>|null $value Value to set for the userStates property.
    */
    public function setUserStates(?array $value): void {
        $this->userStates = $value;
    }

}
