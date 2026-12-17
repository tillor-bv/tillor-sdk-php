<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskTimeEntryWithUser implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var float|null $minutes The minutes property
    */
    private ?float $minutes = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var float|null $seconds The seconds property
    */
    private ?float $seconds = null;
    
    /**
     * @var DateTime|null $spentOn The spentOn property
    */
    private ?DateTime $spentOn = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var TaskTimeEntryWithUser_user|null $user The user property
    */
    private ?TaskTimeEntryWithUser_user $user = null;
    
    /**
     * @var string|null $userId The userId property
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new TaskTimeEntryWithUser and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskTimeEntryWithUser
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskTimeEntryWithUser {
        return new TaskTimeEntryWithUser();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'minutes' => fn(ParseNode $n) => $o->setMinutes($n->getFloatValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'seconds' => fn(ParseNode $n) => $o->setSeconds($n->getFloatValue()),
            'spentOn' => fn(ParseNode $n) => $o->setSpentOn($n->getDateTimeValue()),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'user' => fn(ParseNode $n) => $o->setUser($n->getObjectValue([TaskTimeEntryWithUser_user::class, 'createFromDiscriminatorValue'])),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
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
     * Gets the minutes property value. The minutes property
     * @return float|null
    */
    public function getMinutes(): ?float {
        return $this->minutes;
    }

    /**
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the seconds property value. The seconds property
     * @return float|null
    */
    public function getSeconds(): ?float {
        return $this->seconds;
    }

    /**
     * Gets the spentOn property value. The spentOn property
     * @return DateTime|null
    */
    public function getSpentOn(): ?DateTime {
        return $this->spentOn;
    }

    /**
     * Gets the taskId property value. The taskId property
     * @return string|null
    */
    public function getTaskId(): ?string {
        return $this->taskId;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the user property value. The user property
     * @return TaskTimeEntryWithUser_user|null
    */
    public function getUser(): ?TaskTimeEntryWithUser_user {
        return $this->user;
    }

    /**
     * Gets the userId property value. The userId property
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeFloatValue('minutes', $this->getMinutes());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeFloatValue('seconds', $this->getSeconds());
        $writer->writeDateTimeValue('spentOn', $this->getSpentOn());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('user', $this->getUser());
        $writer->writeStringValue('userId', $this->getUserId());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the minutes property value. The minutes property
     * @param float|null $value Value to set for the minutes property.
    */
    public function setMinutes(?float $value): void {
        $this->minutes = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the seconds property value. The seconds property
     * @param float|null $value Value to set for the seconds property.
    */
    public function setSeconds(?float $value): void {
        $this->seconds = $value;
    }

    /**
     * Sets the spentOn property value. The spentOn property
     * @param DateTime|null $value Value to set for the spentOn property.
    */
    public function setSpentOn(?DateTime $value): void {
        $this->spentOn = $value;
    }

    /**
     * Sets the taskId property value. The taskId property
     * @param string|null $value Value to set for the taskId property.
    */
    public function setTaskId(?string $value): void {
        $this->taskId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the user property value. The user property
     * @param TaskTimeEntryWithUser_user|null $value Value to set for the user property.
    */
    public function setUser(?TaskTimeEntryWithUser_user $value): void {
        $this->user = $value;
    }

    /**
     * Sets the userId property value. The userId property
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

}
