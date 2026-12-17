<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Messages;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MessagesGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<MessagesGetResponse_items_attachments>|null $attachments Only in the response when the request has `include=attachments`.
    */
    private ?array $attachments = null;
    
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
     * @var MessagesGetResponse_items_direction|null $direction The direction property
    */
    private ?MessagesGetResponse_items_direction $direction = null;
    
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
     * @var bool|null $hasAiSources The hasAiSources property
    */
    private ?bool $hasAiSources = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var MessagesGetResponse_items_outboundSenderType|null $outboundSenderType The outboundSenderType property
    */
    private ?MessagesGetResponse_items_outboundSenderType $outboundSenderType = null;
    
    /**
     * @var DateTime|null $readAt The readAt property
    */
    private ?DateTime $readAt = null;
    
    /**
     * @var MessagesGetResponse_items_replyToMessage|null $replyToMessage Only in the response when the request has `include=replyToMessage`.
    */
    private ?MessagesGetResponse_items_replyToMessage $replyToMessage = null;
    
    /**
     * @var string|null $replyToMessageId The replyToMessageId property
    */
    private ?string $replyToMessageId = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var MessagesGetResponse_items_sentByUser|null $sentByUser Only in the response when the request has `include=sentByUser`.
    */
    private ?MessagesGetResponse_items_sentByUser $sentByUser = null;
    
    /**
     * @var string|null $sentByUserId The sentByUserId property
    */
    private ?string $sentByUserId = null;
    
    /**
     * @var string|null $threadId The threadId property
    */
    private ?string $threadId = null;
    
    /**
     * Instantiates a new MessagesGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MessagesGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MessagesGetResponse_items {
        return new MessagesGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attachments property value. Only in the response when the request has `include=attachments`.
     * @return array<MessagesGetResponse_items_attachments>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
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
     * @return MessagesGetResponse_items_direction|null
    */
    public function getDirection(): ?MessagesGetResponse_items_direction {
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
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([MessagesGetResponse_items_attachments::class, 'createFromDiscriminatorValue'])),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deliveredAt' => fn(ParseNode $n) => $o->setDeliveredAt($n->getDateTimeValue()),
            'deliveryErrorMessage' => fn(ParseNode $n) => $o->setDeliveryErrorMessage($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(MessagesGetResponse_items_direction::class)),
            'editedAt' => fn(ParseNode $n) => $o->setEditedAt($n->getDateTimeValue()),
            'externalMessageId' => fn(ParseNode $n) => $o->setExternalMessageId($n->getStringValue()),
            'failedAt' => fn(ParseNode $n) => $o->setFailedAt($n->getDateTimeValue()),
            'hasAiSources' => fn(ParseNode $n) => $o->setHasAiSources($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'outboundSenderType' => fn(ParseNode $n) => $o->setOutboundSenderType($n->getEnumValue(MessagesGetResponse_items_outboundSenderType::class)),
            'readAt' => fn(ParseNode $n) => $o->setReadAt($n->getDateTimeValue()),
            'replyToMessage' => fn(ParseNode $n) => $o->setReplyToMessage($n->getObjectValue([MessagesGetResponse_items_replyToMessage::class, 'createFromDiscriminatorValue'])),
            'replyToMessageId' => fn(ParseNode $n) => $o->setReplyToMessageId($n->getStringValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'sentByUser' => fn(ParseNode $n) => $o->setSentByUser($n->getObjectValue([MessagesGetResponse_items_sentByUser::class, 'createFromDiscriminatorValue'])),
            'sentByUserId' => fn(ParseNode $n) => $o->setSentByUserId($n->getStringValue()),
            'threadId' => fn(ParseNode $n) => $o->setThreadId($n->getStringValue()),
        ];
    }

    /**
     * Gets the hasAiSources property value. The hasAiSources property
     * @return bool|null
    */
    public function getHasAiSources(): ?bool {
        return $this->hasAiSources;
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
     * @return MessagesGetResponse_items_outboundSenderType|null
    */
    public function getOutboundSenderType(): ?MessagesGetResponse_items_outboundSenderType {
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
     * Gets the replyToMessage property value. Only in the response when the request has `include=replyToMessage`.
     * @return MessagesGetResponse_items_replyToMessage|null
    */
    public function getReplyToMessage(): ?MessagesGetResponse_items_replyToMessage {
        return $this->replyToMessage;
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
     * Gets the sentByUser property value. Only in the response when the request has `include=sentByUser`.
     * @return MessagesGetResponse_items_sentByUser|null
    */
    public function getSentByUser(): ?MessagesGetResponse_items_sentByUser {
        return $this->sentByUser;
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
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeDateTimeValue('deliveredAt', $this->getDeliveredAt());
        $writer->writeStringValue('deliveryErrorMessage', $this->getDeliveryErrorMessage());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeDateTimeValue('editedAt', $this->getEditedAt());
        $writer->writeStringValue('externalMessageId', $this->getExternalMessageId());
        $writer->writeDateTimeValue('failedAt', $this->getFailedAt());
        $writer->writeBooleanValue('hasAiSources', $this->getHasAiSources());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('outboundSenderType', $this->getOutboundSenderType());
        $writer->writeDateTimeValue('readAt', $this->getReadAt());
        $writer->writeObjectValue('replyToMessage', $this->getReplyToMessage());
        $writer->writeStringValue('replyToMessageId', $this->getReplyToMessageId());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeObjectValue('sentByUser', $this->getSentByUser());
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
     * Sets the attachments property value. Only in the response when the request has `include=attachments`.
     * @param array<MessagesGetResponse_items_attachments>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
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
     * @param MessagesGetResponse_items_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?MessagesGetResponse_items_direction $value): void {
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
     * Sets the hasAiSources property value. The hasAiSources property
     * @param bool|null $value Value to set for the hasAiSources property.
    */
    public function setHasAiSources(?bool $value): void {
        $this->hasAiSources = $value;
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
     * @param MessagesGetResponse_items_outboundSenderType|null $value Value to set for the outboundSenderType property.
    */
    public function setOutboundSenderType(?MessagesGetResponse_items_outboundSenderType $value): void {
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
     * Sets the replyToMessage property value. Only in the response when the request has `include=replyToMessage`.
     * @param MessagesGetResponse_items_replyToMessage|null $value Value to set for the replyToMessage property.
    */
    public function setReplyToMessage(?MessagesGetResponse_items_replyToMessage $value): void {
        $this->replyToMessage = $value;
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
     * Sets the sentByUser property value. Only in the response when the request has `include=sentByUser`.
     * @param MessagesGetResponse_items_sentByUser|null $value Value to set for the sentByUser property.
    */
    public function setSentByUser(?MessagesGetResponse_items_sentByUser $value): void {
        $this->sentByUser = $value;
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

}
