<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WhatsAppNotificationDeliveryWithNotificationDelivery implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $content The content property
    */
    private ?string $content = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var string|null $externalMessageId The externalMessageId property
    */
    private ?string $externalMessageId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery|null $notificationDelivery Only in the response when the request has `include=notificationDelivery`.
    */
    private ?WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery $notificationDelivery = null;
    
    /**
     * @var string|null $notificationDeliveryId The notificationDeliveryId property
    */
    private ?string $notificationDeliveryId = null;
    
    /**
     * @var DateTime|null $readAt The readAt property
    */
    private ?DateTime $readAt = null;
    
    /**
     * @var WhatsAppNotificationDeliveryWithNotificationDelivery_readStatus|null $readStatus The readStatus property
    */
    private ?WhatsAppNotificationDeliveryWithNotificationDelivery_readStatus $readStatus = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var WhatsAppNotificationDeliveryWithNotificationDelivery_status|null $status The status property
    */
    private ?WhatsAppNotificationDeliveryWithNotificationDelivery_status $status = null;
    
    /**
     * @var string|null $to The to property
    */
    private ?string $to = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new WhatsAppNotificationDeliveryWithNotificationDelivery and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsAppNotificationDeliveryWithNotificationDelivery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsAppNotificationDeliveryWithNotificationDelivery {
        return new WhatsAppNotificationDeliveryWithNotificationDelivery();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the content property value. The content property
     * @return string|null
    */
    public function getContent(): ?string {
        return $this->content;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the errorMessage property value. The errorMessage property
     * @return string|null
    */
    public function getErrorMessage(): ?string {
        return $this->errorMessage;
    }

    /**
     * Gets the externalMessageId property value. The externalMessageId property
     * @return string|null
    */
    public function getExternalMessageId(): ?string {
        return $this->externalMessageId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'content' => fn(ParseNode $n) => $o->setContent($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'externalMessageId' => fn(ParseNode $n) => $o->setExternalMessageId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'notificationDelivery' => fn(ParseNode $n) => $o->setNotificationDelivery($n->getObjectValue([WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery::class, 'createFromDiscriminatorValue'])),
            'notificationDeliveryId' => fn(ParseNode $n) => $o->setNotificationDeliveryId($n->getStringValue()),
            'readAt' => fn(ParseNode $n) => $o->setReadAt($n->getDateTimeValue()),
            'readStatus' => fn(ParseNode $n) => $o->setReadStatus($n->getEnumValue(WhatsAppNotificationDeliveryWithNotificationDelivery_readStatus::class)),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(WhatsAppNotificationDeliveryWithNotificationDelivery_status::class)),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the notificationDelivery property value. Only in the response when the request has `include=notificationDelivery`.
     * @return WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery|null
    */
    public function getNotificationDelivery(): ?WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery {
        return $this->notificationDelivery;
    }

    /**
     * Gets the notificationDeliveryId property value. The notificationDeliveryId property
     * @return string|null
    */
    public function getNotificationDeliveryId(): ?string {
        return $this->notificationDeliveryId;
    }

    /**
     * Gets the readAt property value. The readAt property
     * @return DateTime|null
    */
    public function getReadAt(): ?DateTime {
        return $this->readAt;
    }

    /**
     * Gets the readStatus property value. The readStatus property
     * @return WhatsAppNotificationDeliveryWithNotificationDelivery_readStatus|null
    */
    public function getReadStatus(): ?WhatsAppNotificationDeliveryWithNotificationDelivery_readStatus {
        return $this->readStatus;
    }

    /**
     * Gets the sentAt property value. The sentAt property
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Gets the status property value. The status property
     * @return WhatsAppNotificationDeliveryWithNotificationDelivery_status|null
    */
    public function getStatus(): ?WhatsAppNotificationDeliveryWithNotificationDelivery_status {
        return $this->status;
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
        $writer->writeStringValue('content', $this->getContent());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('externalMessageId', $this->getExternalMessageId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('notificationDelivery', $this->getNotificationDelivery());
        $writer->writeStringValue('notificationDeliveryId', $this->getNotificationDeliveryId());
        $writer->writeDateTimeValue('readAt', $this->getReadAt());
        $writer->writeEnumValue('readStatus', $this->getReadStatus());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the content property value. The content property
     * @param string|null $value Value to set for the content property.
    */
    public function setContent(?string $value): void {
        $this->content = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the externalMessageId property value. The externalMessageId property
     * @param string|null $value Value to set for the externalMessageId property.
    */
    public function setExternalMessageId(?string $value): void {
        $this->externalMessageId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the notificationDelivery property value. Only in the response when the request has `include=notificationDelivery`.
     * @param WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery|null $value Value to set for the notificationDelivery property.
    */
    public function setNotificationDelivery(?WhatsAppNotificationDeliveryWithNotificationDelivery_notificationDelivery $value): void {
        $this->notificationDelivery = $value;
    }

    /**
     * Sets the notificationDeliveryId property value. The notificationDeliveryId property
     * @param string|null $value Value to set for the notificationDeliveryId property.
    */
    public function setNotificationDeliveryId(?string $value): void {
        $this->notificationDeliveryId = $value;
    }

    /**
     * Sets the readAt property value. The readAt property
     * @param DateTime|null $value Value to set for the readAt property.
    */
    public function setReadAt(?DateTime $value): void {
        $this->readAt = $value;
    }

    /**
     * Sets the readStatus property value. The readStatus property
     * @param WhatsAppNotificationDeliveryWithNotificationDelivery_readStatus|null $value Value to set for the readStatus property.
    */
    public function setReadStatus(?WhatsAppNotificationDeliveryWithNotificationDelivery_readStatus $value): void {
        $this->readStatus = $value;
    }

    /**
     * Sets the sentAt property value. The sentAt property
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param WhatsAppNotificationDeliveryWithNotificationDelivery_status|null $value Value to set for the status property.
    */
    public function setStatus(?WhatsAppNotificationDeliveryWithNotificationDelivery_status $value): void {
        $this->status = $value;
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
