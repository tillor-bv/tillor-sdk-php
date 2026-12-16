<?php

namespace Tillor\Generated\Orgs\Item\Tasks\TimeTracker;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TimeTrackerPutRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var int|null $accumulatedMs The accumulatedMs property
    */
    private ?int $accumulatedMs = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TimeTrackerPutRequestBody_note|null $note The note property
    */
    private ?TimeTrackerPutRequestBody_note $note = null;
    
    /**
     * @var TimeTrackerPutRequestBody_runningSince|null $runningSince The runningSince property
    */
    private ?TimeTrackerPutRequestBody_runningSince $runningSince = null;
    
    /**
     * @var string|null $taskId The taskId property
    */
    private ?string $taskId = null;
    
    /**
     * Instantiates a new TimeTrackerPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TimeTrackerPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TimeTrackerPutRequestBody {
        return new TimeTrackerPutRequestBody();
    }

    /**
     * Gets the accumulatedMs property value. The accumulatedMs property
     * @return int|null
    */
    public function getAccumulatedMs(): ?int {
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
            'accumulatedMs' => fn(ParseNode $n) => $o->setAccumulatedMs($n->getIntegerValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getObjectValue([TimeTrackerPutRequestBody_note::class, 'createFromDiscriminatorValue'])),
            'runningSince' => fn(ParseNode $n) => $o->setRunningSince($n->getObjectValue([TimeTrackerPutRequestBody_runningSince::class, 'createFromDiscriminatorValue'])),
            'taskId' => fn(ParseNode $n) => $o->setTaskId($n->getStringValue()),
        ];
    }

    /**
     * Gets the note property value. The note property
     * @return TimeTrackerPutRequestBody_note|null
    */
    public function getNote(): ?TimeTrackerPutRequestBody_note {
        return $this->note;
    }

    /**
     * Gets the runningSince property value. The runningSince property
     * @return TimeTrackerPutRequestBody_runningSince|null
    */
    public function getRunningSince(): ?TimeTrackerPutRequestBody_runningSince {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('accumulatedMs', $this->getAccumulatedMs());
        $writer->writeObjectValue('note', $this->getNote());
        $writer->writeObjectValue('runningSince', $this->getRunningSince());
        $writer->writeStringValue('taskId', $this->getTaskId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accumulatedMs property value. The accumulatedMs property
     * @param int|null $value Value to set for the accumulatedMs property.
    */
    public function setAccumulatedMs(?int $value): void {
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
     * Sets the note property value. The note property
     * @param TimeTrackerPutRequestBody_note|null $value Value to set for the note property.
    */
    public function setNote(?TimeTrackerPutRequestBody_note $value): void {
        $this->note = $value;
    }

    /**
     * Sets the runningSince property value. The runningSince property
     * @param TimeTrackerPutRequestBody_runningSince|null $value Value to set for the runningSince property.
    */
    public function setRunningSince(?TimeTrackerPutRequestBody_runningSince $value): void {
        $this->runningSince = $value;
    }

    /**
     * Sets the taskId property value. The taskId property
     * @param string|null $value Value to set for the taskId property.
    */
    public function setTaskId(?string $value): void {
        $this->taskId = $value;
    }

}
