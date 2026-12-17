<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Messages;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=replyToMessage`.
*/
class MessagesGetResponse_items_replyToMessage implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<MessagesGetResponse_items_replyToMessage_attachments>|null $attachments The attachments property
    */
    private ?array $attachments = null;
    
    /**
     * @var string|null $body The body property
    */
    private ?string $body = null;
    
    /**
     * @var DateTime|null $deletedAt The deletedAt property
    */
    private ?DateTime $deletedAt = null;
    
    /**
     * @var MessagesGetResponse_items_replyToMessage_direction|null $direction The direction property
    */
    private ?MessagesGetResponse_items_replyToMessage_direction $direction = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var MessagesGetResponse_items_replyToMessage_outboundSenderType|null $outboundSenderType The outboundSenderType property
    */
    private ?MessagesGetResponse_items_replyToMessage_outboundSenderType $outboundSenderType = null;
    
    /**
     * @var MessagesGetResponse_items_replyToMessage_sentByUser|null $sentByUser The sentByUser property
    */
    private ?MessagesGetResponse_items_replyToMessage_sentByUser $sentByUser = null;
    
    /**
     * Instantiates a new MessagesGetResponse_items_replyToMessage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MessagesGetResponse_items_replyToMessage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MessagesGetResponse_items_replyToMessage {
        return new MessagesGetResponse_items_replyToMessage();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attachments property value. The attachments property
     * @return array<MessagesGetResponse_items_replyToMessage_attachments>|null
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
     * Gets the deletedAt property value. The deletedAt property
     * @return DateTime|null
    */
    public function getDeletedAt(): ?DateTime {
        return $this->deletedAt;
    }

    /**
     * Gets the direction property value. The direction property
     * @return MessagesGetResponse_items_replyToMessage_direction|null
    */
    public function getDirection(): ?MessagesGetResponse_items_replyToMessage_direction {
        return $this->direction;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachments' => fn(ParseNode $n) => $o->setAttachments($n->getCollectionOfObjectValues([MessagesGetResponse_items_replyToMessage_attachments::class, 'createFromDiscriminatorValue'])),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(MessagesGetResponse_items_replyToMessage_direction::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'outboundSenderType' => fn(ParseNode $n) => $o->setOutboundSenderType($n->getEnumValue(MessagesGetResponse_items_replyToMessage_outboundSenderType::class)),
            'sentByUser' => fn(ParseNode $n) => $o->setSentByUser($n->getObjectValue([MessagesGetResponse_items_replyToMessage_sentByUser::class, 'createFromDiscriminatorValue'])),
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
     * @return MessagesGetResponse_items_replyToMessage_outboundSenderType|null
    */
    public function getOutboundSenderType(): ?MessagesGetResponse_items_replyToMessage_outboundSenderType {
        return $this->outboundSenderType;
    }

    /**
     * Gets the sentByUser property value. The sentByUser property
     * @return MessagesGetResponse_items_replyToMessage_sentByUser|null
    */
    public function getSentByUser(): ?MessagesGetResponse_items_replyToMessage_sentByUser {
        return $this->sentByUser;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('attachments', $this->getAttachments());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('outboundSenderType', $this->getOutboundSenderType());
        $writer->writeObjectValue('sentByUser', $this->getSentByUser());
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
     * Sets the attachments property value. The attachments property
     * @param array<MessagesGetResponse_items_replyToMessage_attachments>|null $value Value to set for the attachments property.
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
     * Sets the deletedAt property value. The deletedAt property
     * @param DateTime|null $value Value to set for the deletedAt property.
    */
    public function setDeletedAt(?DateTime $value): void {
        $this->deletedAt = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param MessagesGetResponse_items_replyToMessage_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?MessagesGetResponse_items_replyToMessage_direction $value): void {
        $this->direction = $value;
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
     * @param MessagesGetResponse_items_replyToMessage_outboundSenderType|null $value Value to set for the outboundSenderType property.
    */
    public function setOutboundSenderType(?MessagesGetResponse_items_replyToMessage_outboundSenderType $value): void {
        $this->outboundSenderType = $value;
    }

    /**
     * Sets the sentByUser property value. The sentByUser property
     * @param MessagesGetResponse_items_replyToMessage_sentByUser|null $value Value to set for the sentByUser property.
    */
    public function setSentByUser(?MessagesGetResponse_items_replyToMessage_sentByUser $value): void {
        $this->sentByUser = $value;
    }

}
