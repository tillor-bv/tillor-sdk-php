<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\GenerateAiDraftReply;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class GenerateAiDraftReplyPostResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $reason The reason property
    */
    private ?string $reason = null;
    
    /**
     * @var GenerateAiDraftReplyPostResponse_reply|null $reply The reply property
    */
    private ?GenerateAiDraftReplyPostResponse_reply $reply = null;
    
    /**
     * Instantiates a new GenerateAiDraftReplyPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GenerateAiDraftReplyPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GenerateAiDraftReplyPostResponse {
        return new GenerateAiDraftReplyPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'reply' => fn(ParseNode $n) => $o->setReply($n->getObjectValue([GenerateAiDraftReplyPostResponse_reply::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the reason property value. The reason property
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the reply property value. The reply property
     * @return GenerateAiDraftReplyPostResponse_reply|null
    */
    public function getReply(): ?GenerateAiDraftReplyPostResponse_reply {
        return $this->reply;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeObjectValue('reply', $this->getReply());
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
     * Sets the reason property value. The reason property
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the reply property value. The reply property
     * @param GenerateAiDraftReplyPostResponse_reply|null $value Value to set for the reply property.
    */
    public function setReply(?GenerateAiDraftReplyPostResponse_reply $value): void {
        $this->reply = $value;
    }

}
