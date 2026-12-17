<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskInboxThreads implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskInboxThreads_channel|null $channel The channel property
    */
    private ?TaskInboxThreads_channel $channel = null;
    
    /**
     * @var TaskInboxThreads_contact|null $contact The contact property
    */
    private ?TaskInboxThreads_contact $contact = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastMessageAt The lastMessageAt property
    */
    private ?DateTime $lastMessageAt = null;
    
    /**
     * @var string|null $lastMessagePreview The lastMessagePreview property
    */
    private ?string $lastMessagePreview = null;
    
    /**
     * @var string|null $participantAvatarS3Key The participantAvatarS3Key property
    */
    private ?string $participantAvatarS3Key = null;
    
    /**
     * @var string|null $participantDisplayName The participantDisplayName property
    */
    private ?string $participantDisplayName = null;
    
    /**
     * @var string|null $participantEmail The participantEmail property
    */
    private ?string $participantEmail = null;
    
    /**
     * @var string|null $participantExternalId The participantExternalId property
    */
    private ?string $participantExternalId = null;
    
    /**
     * @var string|null $participantPhone The participantPhone property
    */
    private ?string $participantPhone = null;
    
    /**
     * Instantiates a new TaskInboxThreads and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskInboxThreads
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskInboxThreads {
        return new TaskInboxThreads();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the channel property value. The channel property
     * @return TaskInboxThreads_channel|null
    */
    public function getChannel(): ?TaskInboxThreads_channel {
        return $this->channel;
    }

    /**
     * Gets the contact property value. The contact property
     * @return TaskInboxThreads_contact|null
    */
    public function getContact(): ?TaskInboxThreads_contact {
        return $this->contact;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(TaskInboxThreads_channel::class)),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([TaskInboxThreads_contact::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastMessageAt' => fn(ParseNode $n) => $o->setLastMessageAt($n->getDateTimeValue()),
            'lastMessagePreview' => fn(ParseNode $n) => $o->setLastMessagePreview($n->getStringValue()),
            'participantAvatarS3Key' => fn(ParseNode $n) => $o->setParticipantAvatarS3Key($n->getStringValue()),
            'participantDisplayName' => fn(ParseNode $n) => $o->setParticipantDisplayName($n->getStringValue()),
            'participantEmail' => fn(ParseNode $n) => $o->setParticipantEmail($n->getStringValue()),
            'participantExternalId' => fn(ParseNode $n) => $o->setParticipantExternalId($n->getStringValue()),
            'participantPhone' => fn(ParseNode $n) => $o->setParticipantPhone($n->getStringValue()),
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
     * Gets the lastMessageAt property value. The lastMessageAt property
     * @return DateTime|null
    */
    public function getLastMessageAt(): ?DateTime {
        return $this->lastMessageAt;
    }

    /**
     * Gets the lastMessagePreview property value. The lastMessagePreview property
     * @return string|null
    */
    public function getLastMessagePreview(): ?string {
        return $this->lastMessagePreview;
    }

    /**
     * Gets the participantAvatarS3Key property value. The participantAvatarS3Key property
     * @return string|null
    */
    public function getParticipantAvatarS3Key(): ?string {
        return $this->participantAvatarS3Key;
    }

    /**
     * Gets the participantDisplayName property value. The participantDisplayName property
     * @return string|null
    */
    public function getParticipantDisplayName(): ?string {
        return $this->participantDisplayName;
    }

    /**
     * Gets the participantEmail property value. The participantEmail property
     * @return string|null
    */
    public function getParticipantEmail(): ?string {
        return $this->participantEmail;
    }

    /**
     * Gets the participantExternalId property value. The participantExternalId property
     * @return string|null
    */
    public function getParticipantExternalId(): ?string {
        return $this->participantExternalId;
    }

    /**
     * Gets the participantPhone property value. The participantPhone property
     * @return string|null
    */
    public function getParticipantPhone(): ?string {
        return $this->participantPhone;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastMessageAt', $this->getLastMessageAt());
        $writer->writeStringValue('lastMessagePreview', $this->getLastMessagePreview());
        $writer->writeStringValue('participantAvatarS3Key', $this->getParticipantAvatarS3Key());
        $writer->writeStringValue('participantDisplayName', $this->getParticipantDisplayName());
        $writer->writeStringValue('participantEmail', $this->getParticipantEmail());
        $writer->writeStringValue('participantExternalId', $this->getParticipantExternalId());
        $writer->writeStringValue('participantPhone', $this->getParticipantPhone());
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
     * Sets the channel property value. The channel property
     * @param TaskInboxThreads_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?TaskInboxThreads_channel $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the contact property value. The contact property
     * @param TaskInboxThreads_contact|null $value Value to set for the contact property.
    */
    public function setContact(?TaskInboxThreads_contact $value): void {
        $this->contact = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastMessageAt property value. The lastMessageAt property
     * @param DateTime|null $value Value to set for the lastMessageAt property.
    */
    public function setLastMessageAt(?DateTime $value): void {
        $this->lastMessageAt = $value;
    }

    /**
     * Sets the lastMessagePreview property value. The lastMessagePreview property
     * @param string|null $value Value to set for the lastMessagePreview property.
    */
    public function setLastMessagePreview(?string $value): void {
        $this->lastMessagePreview = $value;
    }

    /**
     * Sets the participantAvatarS3Key property value. The participantAvatarS3Key property
     * @param string|null $value Value to set for the participantAvatarS3Key property.
    */
    public function setParticipantAvatarS3Key(?string $value): void {
        $this->participantAvatarS3Key = $value;
    }

    /**
     * Sets the participantDisplayName property value. The participantDisplayName property
     * @param string|null $value Value to set for the participantDisplayName property.
    */
    public function setParticipantDisplayName(?string $value): void {
        $this->participantDisplayName = $value;
    }

    /**
     * Sets the participantEmail property value. The participantEmail property
     * @param string|null $value Value to set for the participantEmail property.
    */
    public function setParticipantEmail(?string $value): void {
        $this->participantEmail = $value;
    }

    /**
     * Sets the participantExternalId property value. The participantExternalId property
     * @param string|null $value Value to set for the participantExternalId property.
    */
    public function setParticipantExternalId(?string $value): void {
        $this->participantExternalId = $value;
    }

    /**
     * Sets the participantPhone property value. The participantPhone property
     * @param string|null $value Value to set for the participantPhone property.
    */
    public function setParticipantPhone(?string $value): void {
        $this->participantPhone = $value;
    }

}
