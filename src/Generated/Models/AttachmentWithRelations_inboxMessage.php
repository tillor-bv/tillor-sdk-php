<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=inboxMessage`.
*/
class AttachmentWithRelations_inboxMessage implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var DateTime|null $deletedAt The deletedAt property
    */
    private ?DateTime $deletedAt = null;
    
    /**
     * @var DateTime|null $deliveredAt The deliveredAt property
    */
    private ?DateTime $deliveredAt = null;
    
    /**
     * @var string|null $deliveryErrorMessage The deliveryErrorMessage property
    */
    private ?string $deliveryErrorMessage = null;
    
    /**
     * @var AttachmentWithRelations_inboxMessage_direction|null $direction The direction property
    */
    private ?AttachmentWithRelations_inboxMessage_direction $direction = null;
    
    /**
     * @var DateTime|null $editedAt The editedAt property
    */
    private ?DateTime $editedAt = null;
    
    /**
     * @var string|null $externalMessageId The externalMessageId property
    */
    private ?string $externalMessageId = null;
    
    /**
     * @var DateTime|null $failedAt The failedAt property
    */
    private ?DateTime $failedAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var AttachmentWithRelations_inboxMessage_outboundSenderType|null $outboundSenderType The outboundSenderType property
    */
    private ?AttachmentWithRelations_inboxMessage_outboundSenderType $outboundSenderType = null;
    
    /**
     * @var DateTime|null $readAt The readAt property
    */
    private ?DateTime $readAt = null;
    
    /**
     * @var string|null $replyToMessageId The replyToMessageId property
    */
    private ?string $replyToMessageId = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var string|null $sentByUserId The sentByUserId property
    */
    private ?string $sentByUserId = null;
    
    /**
     * @var string|null $threadId The threadId property
    */
    private ?string $threadId = null;
    
    /**
     * Instantiates a new AttachmentWithRelations_inboxMessage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AttachmentWithRelations_inboxMessage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AttachmentWithRelations_inboxMessage {
        return new AttachmentWithRelations_inboxMessage();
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
     * Gets the deletedAt property value. The deletedAt property
     * @return DateTime|null
    */
    public function getDeletedAt(): ?DateTime {
        return $this->deletedAt;
    }

    /**
     * Gets the deliveredAt property value. The deliveredAt property
     * @return DateTime|null
    */
    public function getDeliveredAt(): ?DateTime {
        return $this->deliveredAt;
    }

    /**
     * Gets the deliveryErrorMessage property value. The deliveryErrorMessage property
     * @return string|null
    */
    public function getDeliveryErrorMessage(): ?string {
        return $this->deliveryErrorMessage;
    }

    /**
     * Gets the direction property value. The direction property
     * @return AttachmentWithRelations_inboxMessage_direction|null
    */
    public function getDirection(): ?AttachmentWithRelations_inboxMessage_direction {
        return $this->direction;
    }

    /**
     * Gets the editedAt property value. The editedAt property
     * @return DateTime|null
    */
    public function getEditedAt(): ?DateTime {
        return $this->editedAt;
    }

    /**
     * Gets the externalMessageId property value. The externalMessageId property
     * @return string|null
    */
    public function getExternalMessageId(): ?string {
        return $this->externalMessageId;
    }

    /**
     * Gets the failedAt property value. The failedAt property
     * @return DateTime|null
    */
    public function getFailedAt(): ?DateTime {
        return $this->failedAt;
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
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deliveredAt' => fn(ParseNode $n) => $o->setDeliveredAt($n->getDateTimeValue()),
            'deliveryErrorMessage' => fn(ParseNode $n) => $o->setDeliveryErrorMessage($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(AttachmentWithRelations_inboxMessage_direction::class)),
            'editedAt' => fn(ParseNode $n) => $o->setEditedAt($n->getDateTimeValue()),
            'externalMessageId' => fn(ParseNode $n) => $o->setExternalMessageId($n->getStringValue()),
            'failedAt' => fn(ParseNode $n) => $o->setFailedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'outboundSenderType' => fn(ParseNode $n) => $o->setOutboundSenderType($n->getEnumValue(AttachmentWithRelations_inboxMessage_outboundSenderType::class)),
            'readAt' => fn(ParseNode $n) => $o->setReadAt($n->getDateTimeValue()),
            'replyToMessageId' => fn(ParseNode $n) => $o->setReplyToMessageId($n->getStringValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'sentByUserId' => fn(ParseNode $n) => $o->setSentByUserId($n->getStringValue()),
            'threadId' => fn(ParseNode $n) => $o->setThreadId($n->getStringValue()),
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
     * Gets the outboundSenderType property value. The outboundSenderType property
     * @return AttachmentWithRelations_inboxMessage_outboundSenderType|null
    */
    public function getOutboundSenderType(): ?AttachmentWithRelations_inboxMessage_outboundSenderType {
        return $this->outboundSenderType;
    }

    /**
     * Gets the readAt property value. The readAt property
     * @return DateTime|null
    */
    public function getReadAt(): ?DateTime {
        return $this->readAt;
    }

    /**
     * Gets the replyToMessageId property value. The replyToMessageId property
     * @return string|null
    */
    public function getReplyToMessageId(): ?string {
        return $this->replyToMessageId;
    }

    /**
     * Gets the sentAt property value. The sentAt property
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Gets the sentByUserId property value. The sentByUserId property
     * @return string|null
    */
    public function getSentByUserId(): ?string {
        return $this->sentByUserId;
    }

    /**
     * Gets the threadId property value. The threadId property
     * @return string|null
    */
    public function getThreadId(): ?string {
        return $this->threadId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeDateTimeValue('deliveredAt', $this->getDeliveredAt());
        $writer->writeStringValue('deliveryErrorMessage', $this->getDeliveryErrorMessage());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeDateTimeValue('editedAt', $this->getEditedAt());
        $writer->writeStringValue('externalMessageId', $this->getExternalMessageId());
        $writer->writeDateTimeValue('failedAt', $this->getFailedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('outboundSenderType', $this->getOutboundSenderType());
        $writer->writeDateTimeValue('readAt', $this->getReadAt());
        $writer->writeStringValue('replyToMessageId', $this->getReplyToMessageId());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeStringValue('sentByUserId', $this->getSentByUserId());
        $writer->writeStringValue('threadId', $this->getThreadId());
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
     * Sets the deletedAt property value. The deletedAt property
     * @param DateTime|null $value Value to set for the deletedAt property.
    */
    public function setDeletedAt(?DateTime $value): void {
        $this->deletedAt = $value;
    }

    /**
     * Sets the deliveredAt property value. The deliveredAt property
     * @param DateTime|null $value Value to set for the deliveredAt property.
    */
    public function setDeliveredAt(?DateTime $value): void {
        $this->deliveredAt = $value;
    }

    /**
     * Sets the deliveryErrorMessage property value. The deliveryErrorMessage property
     * @param string|null $value Value to set for the deliveryErrorMessage property.
    */
    public function setDeliveryErrorMessage(?string $value): void {
        $this->deliveryErrorMessage = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param AttachmentWithRelations_inboxMessage_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?AttachmentWithRelations_inboxMessage_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the editedAt property value. The editedAt property
     * @param DateTime|null $value Value to set for the editedAt property.
    */
    public function setEditedAt(?DateTime $value): void {
        $this->editedAt = $value;
    }

    /**
     * Sets the externalMessageId property value. The externalMessageId property
     * @param string|null $value Value to set for the externalMessageId property.
    */
    public function setExternalMessageId(?string $value): void {
        $this->externalMessageId = $value;
    }

    /**
     * Sets the failedAt property value. The failedAt property
     * @param DateTime|null $value Value to set for the failedAt property.
    */
    public function setFailedAt(?DateTime $value): void {
        $this->failedAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the outboundSenderType property value. The outboundSenderType property
     * @param AttachmentWithRelations_inboxMessage_outboundSenderType|null $value Value to set for the outboundSenderType property.
    */
    public function setOutboundSenderType(?AttachmentWithRelations_inboxMessage_outboundSenderType $value): void {
        $this->outboundSenderType = $value;
    }

    /**
     * Sets the readAt property value. The readAt property
     * @param DateTime|null $value Value to set for the readAt property.
    */
    public function setReadAt(?DateTime $value): void {
        $this->readAt = $value;
    }

    /**
     * Sets the replyToMessageId property value. The replyToMessageId property
     * @param string|null $value Value to set for the replyToMessageId property.
    */
    public function setReplyToMessageId(?string $value): void {
        $this->replyToMessageId = $value;
    }

    /**
     * Sets the sentAt property value. The sentAt property
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the sentByUserId property value. The sentByUserId property
     * @param string|null $value Value to set for the sentByUserId property.
    */
    public function setSentByUserId(?string $value): void {
        $this->sentByUserId = $value;
    }

    /**
     * Sets the threadId property value. The threadId property
     * @param string|null $value Value to set for the threadId property.
    */
    public function setThreadId(?string $value): void {
        $this->threadId = $value;
    }

    /**
     * Gets the metadata property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getMetadata(): mixed {
        return $this->additionalData['metadata'] ?? null;
    }

    /**
     * Sets the metadata property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the metadata property.
    */
    public function setMetadata(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['metadata'] = $value;
    }

    /**
     * Gets the reactions property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getReactions(): mixed {
        return $this->additionalData['reactions'] ?? null;
    }

    /**
     * Sets the reactions property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the reactions property.
    */
    public function setReactions(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['reactions'] = $value;
    }

}
