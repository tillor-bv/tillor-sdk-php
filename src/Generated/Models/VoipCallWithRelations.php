<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipCallWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var VoipCallWithRelations_contact|null $contact Only in the response when the request has `include=contact`.
    */
    private ?VoipCallWithRelations_contact $contact = null;
    
    /**
     * @var string|null $contactId The contactId property
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var VoipCallWithRelations_currentTranscription|null $currentTranscription Only in the response when the request has `include=currentTranscription`.
    */
    private ?VoipCallWithRelations_currentTranscription $currentTranscription = null;
    
    /**
     * @var string|null $currentTranscriptionId The currentTranscriptionId property
    */
    private ?string $currentTranscriptionId = null;
    
    /**
     * @var VoipCallWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?VoipCallWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var VoipCallWithRelations_direction|null $direction The direction property
    */
    private ?VoipCallWithRelations_direction $direction = null;
    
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
     * @var array<VoipCallWithRelations_logs>|null $logs Only in the response when the request has `include=logs`.
    */
    private ?array $logs = null;
    
    /**
     * @var string|null $maybeCallerName The maybeCallerName property
    */
    private ?string $maybeCallerName = null;
    
    /**
     * @var string|null $recordingS3Path The recordingS3Path property
    */
    private ?string $recordingS3Path = null;
    
    /**
     * @var VoipCallWithRelations_recordingStatus|null $recordingStatus The recordingStatus property
    */
    private ?VoipCallWithRelations_recordingStatus $recordingStatus = null;
    
    /**
     * @var VoipCallWithRelations_state|null $state The state property
    */
    private ?VoipCallWithRelations_state $state = null;
    
    /**
     * @var array<Task>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var string|null $to The to property
    */
    private ?string $to = null;
    
    /**
     * @var array<VoipCallTranscription>|null $transcriptions Only in the response when the request has `include=transcriptions`.
    */
    private ?array $transcriptions = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new VoipCallWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipCallWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipCallWithRelations {
        return new VoipCallWithRelations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contact property value. Only in the response when the request has `include=contact`.
     * @return VoipCallWithRelations_contact|null
    */
    public function getContact(): ?VoipCallWithRelations_contact {
        return $this->contact;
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
     * Gets the currentTranscription property value. Only in the response when the request has `include=currentTranscription`.
     * @return VoipCallWithRelations_currentTranscription|null
    */
    public function getCurrentTranscription(): ?VoipCallWithRelations_currentTranscription {
        return $this->currentTranscription;
    }

    /**
     * Gets the currentTranscriptionId property value. The currentTranscriptionId property
     * @return string|null
    */
    public function getCurrentTranscriptionId(): ?string {
        return $this->currentTranscriptionId;
    }

    /**
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return VoipCallWithRelations_customer|null
    */
    public function getCustomer(): ?VoipCallWithRelations_customer {
        return $this->customer;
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
     * @return VoipCallWithRelations_direction|null
    */
    public function getDirection(): ?VoipCallWithRelations_direction {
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
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([VoipCallWithRelations_contact::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currentTranscription' => fn(ParseNode $n) => $o->setCurrentTranscription($n->getObjectValue([VoipCallWithRelations_currentTranscription::class, 'createFromDiscriminatorValue'])),
            'currentTranscriptionId' => fn(ParseNode $n) => $o->setCurrentTranscriptionId($n->getStringValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([VoipCallWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(VoipCallWithRelations_direction::class)),
            'duration' => fn(ParseNode $n) => $o->setDuration($n->getFloatValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'logs' => fn(ParseNode $n) => $o->setLogs($n->getCollectionOfObjectValues([VoipCallWithRelations_logs::class, 'createFromDiscriminatorValue'])),
            'maybeCallerName' => fn(ParseNode $n) => $o->setMaybeCallerName($n->getStringValue()),
            'recordingS3Path' => fn(ParseNode $n) => $o->setRecordingS3Path($n->getStringValue()),
            'recordingStatus' => fn(ParseNode $n) => $o->setRecordingStatus($n->getEnumValue(VoipCallWithRelations_recordingStatus::class)),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(VoipCallWithRelations_state::class)),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
            'transcriptions' => fn(ParseNode $n) => $o->setTranscriptions($n->getCollectionOfObjectValues([VoipCallTranscription::class, 'createFromDiscriminatorValue'])),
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
     * Gets the logs property value. Only in the response when the request has `include=logs`.
     * @return array<VoipCallWithRelations_logs>|null
    */
    public function getLogs(): ?array {
        return $this->logs;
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
     * @return VoipCallWithRelations_recordingStatus|null
    */
    public function getRecordingStatus(): ?VoipCallWithRelations_recordingStatus {
        return $this->recordingStatus;
    }

    /**
     * Gets the state property value. The state property
     * @return VoipCallWithRelations_state|null
    */
    public function getState(): ?VoipCallWithRelations_state {
        return $this->state;
    }

    /**
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<Task>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the to property value. The to property
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Gets the transcriptions property value. Only in the response when the request has `include=transcriptions`.
     * @return array<VoipCallTranscription>|null
    */
    public function getTranscriptions(): ?array {
        return $this->transcriptions;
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
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('currentTranscription', $this->getCurrentTranscription());
        $writer->writeStringValue('currentTranscriptionId', $this->getCurrentTranscriptionId());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeFloatValue('duration', $this->getDuration());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('logs', $this->getLogs());
        $writer->writeStringValue('maybeCallerName', $this->getMaybeCallerName());
        $writer->writeStringValue('recordingS3Path', $this->getRecordingS3Path());
        $writer->writeEnumValue('recordingStatus', $this->getRecordingStatus());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeStringValue('to', $this->getTo());
        $writer->writeCollectionOfObjectValues('transcriptions', $this->getTranscriptions());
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
     * Sets the contact property value. Only in the response when the request has `include=contact`.
     * @param VoipCallWithRelations_contact|null $value Value to set for the contact property.
    */
    public function setContact(?VoipCallWithRelations_contact $value): void {
        $this->contact = $value;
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
     * Sets the currentTranscription property value. Only in the response when the request has `include=currentTranscription`.
     * @param VoipCallWithRelations_currentTranscription|null $value Value to set for the currentTranscription property.
    */
    public function setCurrentTranscription(?VoipCallWithRelations_currentTranscription $value): void {
        $this->currentTranscription = $value;
    }

    /**
     * Sets the currentTranscriptionId property value. The currentTranscriptionId property
     * @param string|null $value Value to set for the currentTranscriptionId property.
    */
    public function setCurrentTranscriptionId(?string $value): void {
        $this->currentTranscriptionId = $value;
    }

    /**
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param VoipCallWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?VoipCallWithRelations_customer $value): void {
        $this->customer = $value;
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
     * @param VoipCallWithRelations_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?VoipCallWithRelations_direction $value): void {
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
     * Sets the logs property value. Only in the response when the request has `include=logs`.
     * @param array<VoipCallWithRelations_logs>|null $value Value to set for the logs property.
    */
    public function setLogs(?array $value): void {
        $this->logs = $value;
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
     * @param VoipCallWithRelations_recordingStatus|null $value Value to set for the recordingStatus property.
    */
    public function setRecordingStatus(?VoipCallWithRelations_recordingStatus $value): void {
        $this->recordingStatus = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param VoipCallWithRelations_state|null $value Value to set for the state property.
    */
    public function setState(?VoipCallWithRelations_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<Task>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

    /**
     * Sets the transcriptions property value. Only in the response when the request has `include=transcriptions`.
     * @param array<VoipCallTranscription>|null $value Value to set for the transcriptions property.
    */
    public function setTranscriptions(?array $value): void {
        $this->transcriptions = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
