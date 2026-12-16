<?php

namespace Tillor\Generated\Orgs\Item\Automations\Item\WebhookUrl;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, WebhookUrlGetResponse_urlMember1
*/
class WebhookUrlGetResponse_url implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var WebhookUrlGetResponse_urlMember1|null $webhookUrlGetResponse_urlMember1 Composed type representation for type WebhookUrlGetResponse_urlMember1
    */
    private ?WebhookUrlGetResponse_urlMember1 $webhookUrlGetResponse_urlMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WebhookUrlGetResponse_url
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WebhookUrlGetResponse_url {
        $result = new WebhookUrlGetResponse_url();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setWebhookUrlGetResponseUrlMember1(new WebhookUrlGetResponse_urlMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWebhookUrlGetResponseUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWebhookUrlGetResponseUrlMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Gets the webhookUrlGetResponse_urlMember1 property value. Composed type representation for type WebhookUrlGetResponse_urlMember1
     * @return WebhookUrlGetResponse_urlMember1|null
    */
    public function getWebhookUrlGetResponseUrlMember1(): ?WebhookUrlGetResponse_urlMember1 {
        return $this->webhookUrlGetResponse_urlMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getWebhookUrlGetResponseUrlMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the webhookUrlGetResponse_urlMember1 property value. Composed type representation for type WebhookUrlGetResponse_urlMember1
     * @param WebhookUrlGetResponse_urlMember1|null $value Value to set for the webhookUrlGetResponse_urlMember1 property.
    */
    public function setWebhookUrlGetResponseUrlMember1(?WebhookUrlGetResponse_urlMember1 $value): void {
        $this->webhookUrlGetResponse_urlMember1 = $value;
    }

}
