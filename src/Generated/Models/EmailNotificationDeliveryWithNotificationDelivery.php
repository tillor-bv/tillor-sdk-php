<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EmailNotificationDeliveryWithNotificationDelivery implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var DateTime|null $clickedAt The clickedAt property
    */
    private ?DateTime $clickedAt = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $from The from property
    */
    private ?string $from = null;
    
    /**
     * @var string|null $htmlBody The htmlBody property
    */
    private ?string $htmlBody = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var EmailNotificationDeliveryWithNotificationDelivery_notificationDelivery|null $notificationDelivery Only in the response when the request has `include=notificationDelivery`.
    */
    private ?EmailNotificationDeliveryWithNotificationDelivery_notificationDelivery $notificationDelivery = null;
    
    /**
     * @var string|null $notificationDeliveryId The notificationDeliveryId property
    */
    private ?string $notificationDeliveryId = null;
    
    /**
     * @var DateTime|null $readAt The readAt property
    */
    private ?DateTime $readAt = null;
    
    /**
     * @var EmailNotificationDeliveryWithNotificationDelivery_readStatus|null $readStatus The readStatus property
    */
    private ?EmailNotificationDeliveryWithNotificationDelivery_readStatus $readStatus = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var EmailNotificationDeliveryWithNotificationDelivery_status|null $status The status property
    */
    private ?EmailNotificationDeliveryWithNotificationDelivery_status $status = null;
    
    /**
     * @var string|null $subject The subject property
    */
    private ?string $subject = null;
    
    /**
     * @var string|null $to The to property
    */
    private ?string $to = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new EmailNotificationDeliveryWithNotificationDelivery and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EmailNotificationDeliveryWithNotificationDelivery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EmailNotificationDeliveryWithNotificationDelivery {
        return new EmailNotificationDeliveryWithNotificationDelivery();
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
     * Gets the clickedAt property value. The clickedAt property
     * @return DateTime|null
    */
    public function getClickedAt(): ?DateTime {
        return $this->clickedAt;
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
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'clickedAt' => fn(ParseNode $n) => $o->setClickedAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'htmlBody' => fn(ParseNode $n) => $o->setHtmlBody($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'notificationDelivery' => fn(ParseNode $n) => $o->setNotificationDelivery($n->getObjectValue([EmailNotificationDeliveryWithNotificationDelivery_notificationDelivery::class, 'createFromDiscriminatorValue'])),
            'notificationDeliveryId' => fn(ParseNode $n) => $o->setNotificationDeliveryId($n->getStringValue()),
            'readAt' => fn(ParseNode $n) => $o->setReadAt($n->getDateTimeValue()),
            'readStatus' => fn(ParseNode $n) => $o->setReadStatus($n->getEnumValue(EmailNotificationDeliveryWithNotificationDelivery_readStatus::class)),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(EmailNotificationDeliveryWithNotificationDelivery_status::class)),
            'subject' => fn(ParseNode $n) => $o->setSubject($n->getStringValue()),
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
     * Gets the htmlBody property value. The htmlBody property
     * @return string|null
    */
    public function getHtmlBody(): ?string {
        return $this->htmlBody;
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
     * @return EmailNotificationDeliveryWithNotificationDelivery_notificationDelivery|null
    */
    public function getNotificationDelivery(): ?EmailNotificationDeliveryWithNotificationDelivery_notificationDelivery {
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
     * @return EmailNotificationDeliveryWithNotificationDelivery_readStatus|null
    */
    public function getReadStatus(): ?EmailNotificationDeliveryWithNotificationDelivery_readStatus {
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
     * @return EmailNotificationDeliveryWithNotificationDelivery_status|null
    */
    public function getStatus(): ?EmailNotificationDeliveryWithNotificationDelivery_status {
        return $this->status;
    }

    /**
     * Gets the subject property value. The subject property
     * @return string|null
    */
    public function getSubject(): ?string {
        return $this->subject;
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
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeDateTimeValue('clickedAt', $this->getClickedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('htmlBody', $this->getHtmlBody());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('notificationDelivery', $this->getNotificationDelivery());
        $writer->writeStringValue('notificationDeliveryId', $this->getNotificationDeliveryId());
        $writer->writeDateTimeValue('readAt', $this->getReadAt());
        $writer->writeEnumValue('readStatus', $this->getReadStatus());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('subject', $this->getSubject());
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
     * Sets the body property value. The body property
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the clickedAt property value. The clickedAt property
     * @param DateTime|null $value Value to set for the clickedAt property.
    */
    public function setClickedAt(?DateTime $value): void {
        $this->clickedAt = $value;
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
     * Sets the htmlBody property value. The htmlBody property
     * @param string|null $value Value to set for the htmlBody property.
    */
    public function setHtmlBody(?string $value): void {
        $this->htmlBody = $value;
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
     * @param EmailNotificationDeliveryWithNotificationDelivery_notificationDelivery|null $value Value to set for the notificationDelivery property.
    */
    public function setNotificationDelivery(?EmailNotificationDeliveryWithNotificationDelivery_notificationDelivery $value): void {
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
     * @param EmailNotificationDeliveryWithNotificationDelivery_readStatus|null $value Value to set for the readStatus property.
    */
    public function setReadStatus(?EmailNotificationDeliveryWithNotificationDelivery_readStatus $value): void {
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
     * @param EmailNotificationDeliveryWithNotificationDelivery_status|null $value Value to set for the status property.
    */
    public function setStatus(?EmailNotificationDeliveryWithNotificationDelivery_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subject property value. The subject property
     * @param string|null $value Value to set for the subject property.
    */
    public function setSubject(?string $value): void {
        $this->subject = $value;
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

    /**
     * Gets the attachments property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getAttachments(): mixed {
        return $this->additionalData['attachments'] ?? null;
    }

    /**
     * Sets the attachments property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the attachments property.
    */
    public function setAttachments(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['attachments'] = $value;
    }

}
