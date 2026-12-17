<?php

namespace Tillor\Generated\Orgs\Item\NotificationInbox\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NotificationInboxGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var NotificationInboxGetResponse_email|null $email The email property
    */
    private ?NotificationInboxGetResponse_email $email = null;
    
    /**
     * @var bool|null $hasEmail The hasEmail property
    */
    private ?bool $hasEmail = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var NotificationInboxGetResponse_notificationType|null $notificationType The notificationType property
    */
    private ?NotificationInboxGetResponse_notificationType $notificationType = null;
    
    /**
     * @var DateTime|null $readAt The readAt property
    */
    private ?DateTime $readAt = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var bool|null $urgent The urgent property
    */
    private ?bool $urgent = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new NotificationInboxGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NotificationInboxGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NotificationInboxGetResponse {
        return new NotificationInboxGetResponse();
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
     * Gets the email property value. The email property
     * @return NotificationInboxGetResponse_email|null
    */
    public function getEmail(): ?NotificationInboxGetResponse_email {
        return $this->email;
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
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([NotificationInboxGetResponse_email::class, 'createFromDiscriminatorValue'])),
            'hasEmail' => fn(ParseNode $n) => $o->setHasEmail($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'notificationType' => fn(ParseNode $n) => $o->setNotificationType($n->getEnumValue(NotificationInboxGetResponse_notificationType::class)),
            'readAt' => fn(ParseNode $n) => $o->setReadAt($n->getDateTimeValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'urgent' => fn(ParseNode $n) => $o->setUrgent($n->getBooleanValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the hasEmail property value. The hasEmail property
     * @return bool|null
    */
    public function getHasEmail(): ?bool {
        return $this->hasEmail;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the notificationType property value. The notificationType property
     * @return NotificationInboxGetResponse_notificationType|null
    */
    public function getNotificationType(): ?NotificationInboxGetResponse_notificationType {
        return $this->notificationType;
    }

    /**
     * Gets the readAt property value. The readAt property
     * @return DateTime|null
    */
    public function getReadAt(): ?DateTime {
        return $this->readAt;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the urgent property value. The urgent property
     * @return bool|null
    */
    public function getUrgent(): ?bool {
        return $this->urgent;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeBooleanValue('hasEmail', $this->getHasEmail());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('notificationType', $this->getNotificationType());
        $writer->writeDateTimeValue('readAt', $this->getReadAt());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeBooleanValue('urgent', $this->getUrgent());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the email property value. The email property
     * @param NotificationInboxGetResponse_email|null $value Value to set for the email property.
    */
    public function setEmail(?NotificationInboxGetResponse_email $value): void {
        $this->email = $value;
    }

    /**
     * Sets the hasEmail property value. The hasEmail property
     * @param bool|null $value Value to set for the hasEmail property.
    */
    public function setHasEmail(?bool $value): void {
        $this->hasEmail = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the notificationType property value. The notificationType property
     * @param NotificationInboxGetResponse_notificationType|null $value Value to set for the notificationType property.
    */
    public function setNotificationType(?NotificationInboxGetResponse_notificationType $value): void {
        $this->notificationType = $value;
    }

    /**
     * Sets the readAt property value. The readAt property
     * @param DateTime|null $value Value to set for the readAt property.
    */
    public function setReadAt(?DateTime $value): void {
        $this->readAt = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the urgent property value. The urgent property
     * @param bool|null $value Value to set for the urgent property.
    */
    public function setUrgent(?bool $value): void {
        $this->urgent = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
