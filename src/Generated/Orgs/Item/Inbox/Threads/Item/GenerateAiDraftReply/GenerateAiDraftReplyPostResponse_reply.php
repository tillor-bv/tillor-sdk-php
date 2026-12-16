<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\GenerateAiDraftReply;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes GenerateAiDraftReplyPostResponse_replyMember1, string
*/
class GenerateAiDraftReplyPostResponse_reply implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var GenerateAiDraftReplyPostResponse_replyMember1|null $generateAiDraftReplyPostResponse_replyMember1 Composed type representation for type GenerateAiDraftReplyPostResponse_replyMember1
    */
    private ?GenerateAiDraftReplyPostResponse_replyMember1 $generateAiDraftReplyPostResponse_replyMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GenerateAiDraftReplyPostResponse_reply
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GenerateAiDraftReplyPostResponse_reply {
        $result = new GenerateAiDraftReplyPostResponse_reply();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setGenerateAiDraftReplyPostResponseReplyMember1(new GenerateAiDraftReplyPostResponse_replyMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getGenerateAiDraftReplyPostResponseReplyMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getGenerateAiDraftReplyPostResponseReplyMember1());
        }
        return [];
    }

    /**
     * Gets the generateAiDraftReplyPostResponse_replyMember1 property value. Composed type representation for type GenerateAiDraftReplyPostResponse_replyMember1
     * @return GenerateAiDraftReplyPostResponse_replyMember1|null
    */
    public function getGenerateAiDraftReplyPostResponseReplyMember1(): ?GenerateAiDraftReplyPostResponse_replyMember1 {
        return $this->generateAiDraftReplyPostResponse_replyMember1;
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getGenerateAiDraftReplyPostResponseReplyMember1());
        }
    }

    /**
     * Sets the generateAiDraftReplyPostResponse_replyMember1 property value. Composed type representation for type GenerateAiDraftReplyPostResponse_replyMember1
     * @param GenerateAiDraftReplyPostResponse_replyMember1|null $value Value to set for the generateAiDraftReplyPostResponse_replyMember1 property.
    */
    public function setGenerateAiDraftReplyPostResponseReplyMember1(?GenerateAiDraftReplyPostResponse_replyMember1 $value): void {
        $this->generateAiDraftReplyPostResponse_replyMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
