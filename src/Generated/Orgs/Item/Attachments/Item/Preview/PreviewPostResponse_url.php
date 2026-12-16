<?php

namespace Tillor\Generated\Orgs\Item\Attachments\Item\Preview;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PreviewPostResponse_urlMember1, string
*/
class PreviewPostResponse_url implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PreviewPostResponse_urlMember1|null $previewPostResponse_urlMember1 Composed type representation for type PreviewPostResponse_urlMember1
    */
    private ?PreviewPostResponse_urlMember1 $previewPostResponse_urlMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewPostResponse_url
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewPostResponse_url {
        $result = new PreviewPostResponse_url();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPreviewPostResponseUrlMember1(new PreviewPostResponse_urlMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPreviewPostResponseUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPreviewPostResponseUrlMember1());
        }
        return [];
    }

    /**
     * Gets the previewPostResponse_urlMember1 property value. Composed type representation for type PreviewPostResponse_urlMember1
     * @return PreviewPostResponse_urlMember1|null
    */
    public function getPreviewPostResponseUrlMember1(): ?PreviewPostResponse_urlMember1 {
        return $this->previewPostResponse_urlMember1;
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
            $writer->writeObjectValue(null, $this->getPreviewPostResponseUrlMember1());
        }
    }

    /**
     * Sets the previewPostResponse_urlMember1 property value. Composed type representation for type PreviewPostResponse_urlMember1
     * @param PreviewPostResponse_urlMember1|null $value Value to set for the previewPostResponse_urlMember1 property.
    */
    public function setPreviewPostResponseUrlMember1(?PreviewPostResponse_urlMember1 $value): void {
        $this->previewPostResponse_urlMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
