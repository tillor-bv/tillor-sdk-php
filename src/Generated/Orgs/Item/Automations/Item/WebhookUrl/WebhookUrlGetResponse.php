<?php

namespace Tillor\Generated\Orgs\Item\Automations\Item\WebhookUrl;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WebhookUrlGetResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var WebhookUrlGetResponse_url|null $url The url property
    */
    private ?WebhookUrlGetResponse_url $url = null;
    
    /**
     * Instantiates a new WebhookUrlGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WebhookUrlGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WebhookUrlGetResponse {
        return new WebhookUrlGetResponse();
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
            'url' => fn(ParseNode $n) => $o->setUrl($n->getObjectValue([WebhookUrlGetResponse_url::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the url property value. The url property
     * @return WebhookUrlGetResponse_url|null
    */
    public function getUrl(): ?WebhookUrlGetResponse_url {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('url', $this->getUrl());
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
     * Sets the url property value. The url property
     * @param WebhookUrlGetResponse_url|null $value Value to set for the url property.
    */
    public function setUrl(?WebhookUrlGetResponse_url $value): void {
        $this->url = $value;
    }

}
