<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipCall implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $currentTranscriptionId The currentTranscriptionId property
    */
    private ?string $currentTranscriptionId = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var VoipCall_direction|null $direction The direction property
    */
    private ?VoipCall_direction $direction = null;
    
    /**
     * @var float|null $duration The duration property
    */
    private ?float $duration = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $from The from property
    */
    private ?string $from = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $maybeCallerName The maybeCallerName property
    */
    private ?string $maybeCallerName = null;
    
    /**
     * @var string|null $recordingS3Path The recordingS3Path property
    */
    private ?string $recordingS3Path = null;
    
    /**
     * @var VoipCall_recordingStatus|null $recordingStatus The recordingStatus property
    */
    private ?VoipCall_recordingStatus $recordingStatus = null;
    
    /**
     * @var VoipCall_state|null $state The state property
    */
    private ?VoipCall_state $state = null;
    
    /**
     * @var string|null $to The to property
    */
    private ?string $to = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new VoipCall and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipCall
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipCall {
        return new VoipCall();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contactId property value. The contactId property
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the currentTranscriptionId property value. The currentTranscriptionId property
     * @return string|null
    */
    public function getCurrentTranscriptionId(): ?string {
        return $this->currentTranscriptionId;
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
     * @return VoipCall_direction|null
    */
    public function getDirection(): ?VoipCall_direction {
        return $this->direction;
    }

    /**
     * Gets the duration property value. The duration property
     * @return float|null
    */
    public function getDuration(): ?float {
        return $this->duration;
    }

    /**
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currentTranscriptionId' => fn(ParseNode $n) => $o->setCurrentTranscriptionId($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(VoipCall_direction::class)),
            'duration' => fn(ParseNode $n) => $o->setDuration($n->getFloatValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'maybeCallerName' => fn(ParseNode $n) => $o->setMaybeCallerName($n->getStringValue()),
            'recordingS3Path' => fn(ParseNode $n) => $o->setRecordingS3Path($n->getStringValue()),
            'recordingStatus' => fn(ParseNode $n) => $o->setRecordingStatus($n->getEnumValue(VoipCall_recordingStatus::class)),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(VoipCall_state::class)),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the maybeCallerName property value. The maybeCallerName property
     * @return string|null
    */
    public function getMaybeCallerName(): ?string {
        return $this->maybeCallerName;
    }

    /**
     * Gets the recordingS3Path property value. The recordingS3Path property
     * @return string|null
    */
    public function getRecordingS3Path(): ?string {
        return $this->recordingS3Path;
    }

    /**
     * Gets the recordingStatus property value. The recordingStatus property
     * @return VoipCall_recordingStatus|null
    */
    public function getRecordingStatus(): ?VoipCall_recordingStatus {
        return $this->recordingStatus;
    }

    /**
     * Gets the state property value. The state property
     * @return VoipCall_state|null
    */
    public function getState(): ?VoipCall_state {
        return $this->state;
    }

    /**
     * Gets the to property value. The to property
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currentTranscriptionId', $this->getCurrentTranscriptionId());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeFloatValue('duration', $this->getDuration());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('maybeCallerName', $this->getMaybeCallerName());
        $writer->writeStringValue('recordingS3Path', $this->getRecordingS3Path());
        $writer->writeEnumValue('recordingStatus', $this->getRecordingStatus());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeStringValue('to', $this->getTo());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the contactId property value. The contactId property
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the currentTranscriptionId property value. The currentTranscriptionId property
     * @param string|null $value Value to set for the currentTranscriptionId property.
    */
    public function setCurrentTranscriptionId(?string $value): void {
        $this->currentTranscriptionId = $value;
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
     * @param VoipCall_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?VoipCall_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the duration property value. The duration property
     * @param float|null $value Value to set for the duration property.
    */
    public function setDuration(?float $value): void {
        $this->duration = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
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
     * Sets the maybeCallerName property value. The maybeCallerName property
     * @param string|null $value Value to set for the maybeCallerName property.
    */
    public function setMaybeCallerName(?string $value): void {
        $this->maybeCallerName = $value;
    }

    /**
     * Sets the recordingS3Path property value. The recordingS3Path property
     * @param string|null $value Value to set for the recordingS3Path property.
    */
    public function setRecordingS3Path(?string $value): void {
        $this->recordingS3Path = $value;
    }

    /**
     * Sets the recordingStatus property value. The recordingStatus property
     * @param VoipCall_recordingStatus|null $value Value to set for the recordingStatus property.
    */
    public function setRecordingStatus(?VoipCall_recordingStatus $value): void {
        $this->recordingStatus = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param VoipCall_state|null $value Value to set for the state property.
    */
    public function setState(?VoipCall_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
