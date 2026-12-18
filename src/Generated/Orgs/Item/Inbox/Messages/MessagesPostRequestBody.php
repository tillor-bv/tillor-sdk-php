<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Messages;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class MessagesPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $attachmentIds The attachmentIds property
    */
    private ?array $attachmentIds = null;
    
    /**
     * @var string|null $body The body property
    */
    private ?string $body = null;
    
    /**
     * @var string|null $clientMessageId The clientMessageId property
    */
    private ?string $clientMessageId = null;
    
    /**
     * @var bool|null $forceWhatsAppTemplate The forceWhatsAppTemplate property
    */
    private ?bool $forceWhatsAppTemplate = null;
    
    /**
     * @var string|null $replyToMessageId The replyToMessageId property
    */
    private ?string $replyToMessageId = null;
    
    /**
     * @var string|null $sourceLocale The sourceLocale property
    */
    private ?string $sourceLocale = null;
    
    /**
     * @var string|null $targetLocale The targetLocale property
    */
    private ?string $targetLocale = null;
    
    /**
     * @var string|null $threadId The threadId property
    */
    private ?string $threadId = null;
    
    /**
     * @var string|null $translatedBody The translatedBody property
    */
    private ?string $translatedBody = null;
    
    /**
     * Instantiates a new MessagesPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MessagesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MessagesPostRequestBody {
        return new MessagesPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attachmentIds property value. The attachmentIds property
     * @return array<string>|null
    */
    public function getAttachmentIds(): ?array {
        return $this->attachmentIds;
    }

    /**
     * Gets the body property value. The body property
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the clientMessageId property value. The clientMessageId property
     * @return string|null
    */
    public function getClientMessageId(): ?string {
        return $this->clientMessageId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachmentIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAttachmentIds($val);
            },
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'clientMessageId' => fn(ParseNode $n) => $o->setClientMessageId($n->getStringValue()),
            'forceWhatsAppTemplate' => fn(ParseNode $n) => $o->setForceWhatsAppTemplate($n->getBooleanValue()),
            'replyToMessageId' => fn(ParseNode $n) => $o->setReplyToMessageId($n->getStringValue()),
            'sourceLocale' => fn(ParseNode $n) => $o->setSourceLocale($n->getStringValue()),
            'targetLocale' => fn(ParseNode $n) => $o->setTargetLocale($n->getStringValue()),
            'threadId' => fn(ParseNode $n) => $o->setThreadId($n->getStringValue()),
            'translatedBody' => fn(ParseNode $n) => $o->setTranslatedBody($n->getStringValue()),
        ];
    }

    /**
     * Gets the forceWhatsAppTemplate property value. The forceWhatsAppTemplate property
     * @return bool|null
    */
    public function getForceWhatsAppTemplate(): ?bool {
        return $this->forceWhatsAppTemplate;
    }

    /**
     * Gets the replyToMessageId property value. The replyToMessageId property
     * @return string|null
    */
    public function getReplyToMessageId(): ?string {
        return $this->replyToMessageId;
    }

    /**
     * Gets the sourceLocale property value. The sourceLocale property
     * @return string|null
    */
    public function getSourceLocale(): ?string {
        return $this->sourceLocale;
    }

    /**
     * Gets the targetLocale property value. The targetLocale property
     * @return string|null
    */
    public function getTargetLocale(): ?string {
        return $this->targetLocale;
    }

    /**
     * Gets the threadId property value. The threadId property
     * @return string|null
    */
    public function getThreadId(): ?string {
        return $this->threadId;
    }

    /**
     * Gets the translatedBody property value. The translatedBody property
     * @return string|null
    */
    public function getTranslatedBody(): ?string {
        return $this->translatedBody;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('attachmentIds', $this->getAttachmentIds());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeStringValue('clientMessageId', $this->getClientMessageId());
        $writer->writeBooleanValue('forceWhatsAppTemplate', $this->getForceWhatsAppTemplate());
        $writer->writeStringValue('replyToMessageId', $this->getReplyToMessageId());
        $writer->writeStringValue('sourceLocale', $this->getSourceLocale());
        $writer->writeStringValue('targetLocale', $this->getTargetLocale());
        $writer->writeStringValue('threadId', $this->getThreadId());
        $writer->writeStringValue('translatedBody', $this->getTranslatedBody());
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
     * Sets the attachmentIds property value. The attachmentIds property
     * @param array<string>|null $value Value to set for the attachmentIds property.
    */
    public function setAttachmentIds(?array $value): void {
        $this->attachmentIds = $value;
    }

    /**
     * Sets the body property value. The body property
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the clientMessageId property value. The clientMessageId property
     * @param string|null $value Value to set for the clientMessageId property.
    */
    public function setClientMessageId(?string $value): void {
        $this->clientMessageId = $value;
    }

    /**
     * Sets the forceWhatsAppTemplate property value. The forceWhatsAppTemplate property
     * @param bool|null $value Value to set for the forceWhatsAppTemplate property.
    */
    public function setForceWhatsAppTemplate(?bool $value): void {
        $this->forceWhatsAppTemplate = $value;
    }

    /**
     * Sets the replyToMessageId property value. The replyToMessageId property
     * @param string|null $value Value to set for the replyToMessageId property.
    */
    public function setReplyToMessageId(?string $value): void {
        $this->replyToMessageId = $value;
    }

    /**
     * Sets the sourceLocale property value. The sourceLocale property
     * @param string|null $value Value to set for the sourceLocale property.
    */
    public function setSourceLocale(?string $value): void {
        $this->sourceLocale = $value;
    }

    /**
     * Sets the targetLocale property value. The targetLocale property
     * @param string|null $value Value to set for the targetLocale property.
    */
    public function setTargetLocale(?string $value): void {
        $this->targetLocale = $value;
    }

    /**
     * Sets the threadId property value. The threadId property
     * @param string|null $value Value to set for the threadId property.
    */
    public function setThreadId(?string $value): void {
        $this->threadId = $value;
    }

    /**
     * Sets the translatedBody property value. The translatedBody property
     * @param string|null $value Value to set for the translatedBody property.
    */
    public function setTranslatedBody(?string $value): void {
        $this->translatedBody = $value;
    }

}
