<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PushNotificationDeliveryWithNotificationDelivery implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $body The body property
    */
    private ?string $body = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var PushNotificationDeliveryWithNotificationDelivery_notificationDelivery|null $notificationDelivery Only in the response when the request has `include=notificationDelivery`.
    */
    private ?PushNotificationDeliveryWithNotificationDelivery_notificationDelivery $notificationDelivery = null;
    
    /**
     * @var string|null $notificationDeliveryId The notificationDeliveryId property
    */
    private ?string $notificationDeliveryId = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var PushNotificationDeliveryWithNotificationDelivery_status|null $status The status property
    */
    private ?PushNotificationDeliveryWithNotificationDelivery_status $status = null;
    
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
     * @var string|null $userId The userId property
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new PushNotificationDeliveryWithNotificationDelivery and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PushNotificationDeliveryWithNotificationDelivery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PushNotificationDeliveryWithNotificationDelivery {
        return new PushNotificationDeliveryWithNotificationDelivery();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the body property value. The body property
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'notificationDelivery' => fn(ParseNode $n) => $o->setNotificationDelivery($n->getObjectValue([PushNotificationDeliveryWithNotificationDelivery_notificationDelivery::class, 'createFromDiscriminatorValue'])),
            'notificationDeliveryId' => fn(ParseNode $n) => $o->setNotificationDeliveryId($n->getStringValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PushNotificationDeliveryWithNotificationDelivery_status::class)),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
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
     * Gets the notificationDelivery property value. Only in the response when the request has `include=notificationDelivery`.
     * @return PushNotificationDeliveryWithNotificationDelivery_notificationDelivery|null
    */
    public function getNotificationDelivery(): ?PushNotificationDeliveryWithNotificationDelivery_notificationDelivery {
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
     * Gets the sentAt property value. The sentAt property
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Gets the status property value. The status property
     * @return PushNotificationDeliveryWithNotificationDelivery_status|null
    */
    public function getStatus(): ?PushNotificationDeliveryWithNotificationDelivery_status {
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
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('notificationDelivery', $this->getNotificationDelivery());
        $writer->writeStringValue('notificationDeliveryId', $this->getNotificationDeliveryId());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the body property value. The body property
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the notificationDelivery property value. Only in the response when the request has `include=notificationDelivery`.
     * @param PushNotificationDeliveryWithNotificationDelivery_notificationDelivery|null $value Value to set for the notificationDelivery property.
    */
    public function setNotificationDelivery(?PushNotificationDeliveryWithNotificationDelivery_notificationDelivery $value): void {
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
     * Sets the sentAt property value. The sentAt property
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PushNotificationDeliveryWithNotificationDelivery_status|null $value Value to set for the status property.
    */
    public function setStatus(?PushNotificationDeliveryWithNotificationDelivery_status $value): void {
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

    /**
     * Sets the userId property value. The userId property
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

    /**
     * Gets the data property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getData(): mixed {
        return $this->additionalData['data'] ?? null;
    }

    /**
     * Sets the data property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the data property.
    */
    public function setData(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['data'] = $value;
    }

}
