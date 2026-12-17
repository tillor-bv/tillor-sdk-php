<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskVoipCalls implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var TaskVoipCalls_currentTranscription|null $currentTranscription The currentTranscription property
    */
    private ?TaskVoipCalls_currentTranscription $currentTranscription = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var TaskVoipCalls_direction|null $direction The direction property
    */
    private ?TaskVoipCalls_direction $direction = null;
    
    /**
     * @var string|null $from The from property
    */
    private ?string $from = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $recordingS3Path The recordingS3Path property
    */
    private ?string $recordingS3Path = null;
    
    /**
     * @var string|null $to The to property
    */
    private ?string $to = null;
    
    /**
     * Instantiates a new TaskVoipCalls and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskVoipCalls
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskVoipCalls {
        return new TaskVoipCalls();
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
     * Gets the currentTranscription property value. The currentTranscription property
     * @return TaskVoipCalls_currentTranscription|null
    */
    public function getCurrentTranscription(): ?TaskVoipCalls_currentTranscription {
        return $this->currentTranscription;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the direction property value. The direction property
     * @return TaskVoipCalls_direction|null
    */
    public function getDirection(): ?TaskVoipCalls_direction {
        return $this->direction;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currentTranscription' => fn(ParseNode $n) => $o->setCurrentTranscription($n->getObjectValue([TaskVoipCalls_currentTranscription::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(TaskVoipCalls_direction::class)),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'recordingS3Path' => fn(ParseNode $n) => $o->setRecordingS3Path($n->getStringValue()),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return string|null
    */
    public function getFrom(): ?string {
        return $this->from;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the recordingS3Path property value. The recordingS3Path property
     * @return string|null
    */
    public function getRecordingS3Path(): ?string {
        return $this->recordingS3Path;
    }

    /**
     * Gets the to property value. The to property
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('currentTranscription', $this->getCurrentTranscription());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('recordingS3Path', $this->getRecordingS3Path());
        $writer->writeStringValue('to', $this->getTo());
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
     * Sets the currentTranscription property value. The currentTranscription property
     * @param TaskVoipCalls_currentTranscription|null $value Value to set for the currentTranscription property.
    */
    public function setCurrentTranscription(?TaskVoipCalls_currentTranscription $value): void {
        $this->currentTranscription = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param TaskVoipCalls_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?TaskVoipCalls_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param string|null $value Value to set for the from property.
    */
    public function setFrom(?string $value): void {
        $this->from = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the recordingS3Path property value. The recordingS3Path property
     * @param string|null $value Value to set for the recordingS3Path property.
    */
    public function setRecordingS3Path(?string $value): void {
        $this->recordingS3Path = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

}
