<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InboxEventWithAiHandoff implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InboxEventWithAiHandoff_aiHandoff|null $aiHandoff The aiHandoff property
    */
    private ?InboxEventWithAiHandoff_aiHandoff $aiHandoff = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $dedupeKey The dedupeKey property
    */
    private ?string $dedupeKey = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $threadId The threadId property
    */
    private ?string $threadId = null;
    
    /**
     * @var InboxEventWithAiHandoff_type|null $type The type property
    */
    private ?InboxEventWithAiHandoff_type $type = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new InboxEventWithAiHandoff and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InboxEventWithAiHandoff
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InboxEventWithAiHandoff {
        return new InboxEventWithAiHandoff();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiHandoff property value. The aiHandoff property
     * @return InboxEventWithAiHandoff_aiHandoff|null
    */
    public function getAiHandoff(): ?InboxEventWithAiHandoff_aiHandoff {
        return $this->aiHandoff;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the dedupeKey property value. The dedupeKey property
     * @return string|null
    */
    public function getDedupeKey(): ?string {
        return $this->dedupeKey;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiHandoff' => fn(ParseNode $n) => $o->setAiHandoff($n->getObjectValue([InboxEventWithAiHandoff_aiHandoff::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'dedupeKey' => fn(ParseNode $n) => $o->setDedupeKey($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'threadId' => fn(ParseNode $n) => $o->setThreadId($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(InboxEventWithAiHandoff_type::class)),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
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
     * Gets the threadId property value. The threadId property
     * @return string|null
    */
    public function getThreadId(): ?string {
        return $this->threadId;
    }

    /**
     * Gets the type property value. The type property
     * @return InboxEventWithAiHandoff_type|null
    */
    public function getType(): ?InboxEventWithAiHandoff_type {
        return $this->type;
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
        $writer->writeObjectValue('aiHandoff', $this->getAiHandoff());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('dedupeKey', $this->getDedupeKey());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('threadId', $this->getThreadId());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the aiHandoff property value. The aiHandoff property
     * @param InboxEventWithAiHandoff_aiHandoff|null $value Value to set for the aiHandoff property.
    */
    public function setAiHandoff(?InboxEventWithAiHandoff_aiHandoff $value): void {
        $this->aiHandoff = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the dedupeKey property value. The dedupeKey property
     * @param string|null $value Value to set for the dedupeKey property.
    */
    public function setDedupeKey(?string $value): void {
        $this->dedupeKey = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the threadId property value. The threadId property
     * @param string|null $value Value to set for the threadId property.
    */
    public function setThreadId(?string $value): void {
        $this->threadId = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param InboxEventWithAiHandoff_type|null $value Value to set for the type property.
    */
    public function setType(?InboxEventWithAiHandoff_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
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

}
