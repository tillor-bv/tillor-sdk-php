<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\PreviewOutboundTranslation;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PreviewOutboundTranslationPostResponse_translatedBodyMember1, string
*/
class PreviewOutboundTranslationPostResponse_translatedBody implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PreviewOutboundTranslationPostResponse_translatedBodyMember1|null $previewOutboundTranslationPostResponse_translatedBodyMember1 Composed type representation for type PreviewOutboundTranslationPostResponse_translatedBodyMember1
    */
    private ?PreviewOutboundTranslationPostResponse_translatedBodyMember1 $previewOutboundTranslationPostResponse_translatedBodyMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewOutboundTranslationPostResponse_translatedBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewOutboundTranslationPostResponse_translatedBody {
        $result = new PreviewOutboundTranslationPostResponse_translatedBody();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPreviewOutboundTranslationPostResponseTranslatedBodyMember1(new PreviewOutboundTranslationPostResponse_translatedBodyMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPreviewOutboundTranslationPostResponseTranslatedBodyMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPreviewOutboundTranslationPostResponseTranslatedBodyMember1());
        }
        return [];
    }

    /**
     * Gets the previewOutboundTranslationPostResponse_translatedBodyMember1 property value. Composed type representation for type PreviewOutboundTranslationPostResponse_translatedBodyMember1
     * @return PreviewOutboundTranslationPostResponse_translatedBodyMember1|null
    */
    public function getPreviewOutboundTranslationPostResponseTranslatedBodyMember1(): ?PreviewOutboundTranslationPostResponse_translatedBodyMember1 {
        return $this->previewOutboundTranslationPostResponse_translatedBodyMember1;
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
            $writer->writeObjectValue(null, $this->getPreviewOutboundTranslationPostResponseTranslatedBodyMember1());
        }
    }

    /**
     * Sets the previewOutboundTranslationPostResponse_translatedBodyMember1 property value. Composed type representation for type PreviewOutboundTranslationPostResponse_translatedBodyMember1
     * @param PreviewOutboundTranslationPostResponse_translatedBodyMember1|null $value Value to set for the previewOutboundTranslationPostResponse_translatedBodyMember1 property.
    */
    public function setPreviewOutboundTranslationPostResponseTranslatedBodyMember1(?PreviewOutboundTranslationPostResponse_translatedBodyMember1 $value): void {
        $this->previewOutboundTranslationPostResponse_translatedBodyMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
