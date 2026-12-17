<?php

namespace Tillor\Generated\Orgs\Item\Tasks\TimeTracker;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TimeTrackerDeleteResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var float|null $accumulatedMs The accumulatedMs property
    */
    private ?float $accumulatedMs = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var DateTime|null $runningSince The runningSince property
    */
    private ?DateTime $runningSince = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var TimeTrackerDeleteResponse_user|null $user The user property
    */
    private ?TimeTrackerDeleteResponse_user $user = null;
    
    /**
     * @var string|null $userId The userId property
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new TimeTrackerDeleteResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TimeTrackerDeleteResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TimeTrackerDeleteResponse {
        return new TimeTrackerDeleteResponse();
    }

    /**
     * Gets the accumulatedMs property value. The accumulatedMs property
     * @return float|null
    */
    public function getAccumulatedMs(): ?float {
        return $this->accumulatedMs;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accumulatedMs' => fn(ParseNode $n) => $o->setAccumulatedMs($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'runningSince' => fn(ParseNode $n) => $o->setRunningSince($n->getDateTimeValue()),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'user' => fn(ParseNode $n) => $o->setUser($n->getObjectValue([TimeTrackerDeleteResponse_user::class, 'createFromDiscriminatorValue'])),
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
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the runningSince property value. The runningSince property
     * @return DateTime|null
    */
    public function getRunningSince(): ?DateTime {
        return $this->runningSince;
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
     * @return TimeTrackerDeleteResponse_user|null
    */
    public function getUser(): ?TimeTrackerDeleteResponse_user {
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
        $writer->writeFloatValue('accumulatedMs', $this->getAccumulatedMs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeDateTimeValue('runningSince', $this->getRunningSince());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('user', $this->getUser());
        $writer->writeStringValue('userId', $this->getUserId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accumulatedMs property value. The accumulatedMs property
     * @param float|null $value Value to set for the accumulatedMs property.
    */
    public function setAccumulatedMs(?float $value): void {
        $this->accumulatedMs = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the runningSince property value. The runningSince property
     * @param DateTime|null $value Value to set for the runningSince property.
    */
    public function setRunningSince(?DateTime $value): void {
        $this->runningSince = $value;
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
     * @param TimeTrackerDeleteResponse_user|null $value Value to set for the user property.
    */
    public function setUser(?TimeTrackerDeleteResponse_user $value): void {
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
