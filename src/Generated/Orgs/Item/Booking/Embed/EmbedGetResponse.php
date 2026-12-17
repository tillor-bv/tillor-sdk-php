<?php

namespace Tillor\Generated\Orgs\Item\Booking\Embed;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EmbedGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $appUrl The appUrl property
    */
    private ?string $appUrl = null;
    
    /**
     * @var string|null $hostedUrl The hostedUrl property
    */
    private ?string $hostedUrl = null;
    
    /**
     * @var string|null $orgId The orgId property
    */
    private ?string $orgId = null;
    
    /**
     * @var string|null $snippet The snippet property
    */
    private ?string $snippet = null;
    
    /**
     * @var string|null $widgetPublicKey The widgetPublicKey property
    */
    private ?string $widgetPublicKey = null;
    
    /**
     * Instantiates a new EmbedGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EmbedGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EmbedGetResponse {
        return new EmbedGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the appUrl property value. The appUrl property
     * @return string|null
    */
    public function getAppUrl(): ?string {
        return $this->appUrl;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'appUrl' => fn(ParseNode $n) => $o->setAppUrl($n->getStringValue()),
            'hostedUrl' => fn(ParseNode $n) => $o->setHostedUrl($n->getStringValue()),
            'orgId' => fn(ParseNode $n) => $o->setOrgId($n->getStringValue()),
            'snippet' => fn(ParseNode $n) => $o->setSnippet($n->getStringValue()),
            'widgetPublicKey' => fn(ParseNode $n) => $o->setWidgetPublicKey($n->getStringValue()),
        ];
    }

    /**
     * Gets the hostedUrl property value. The hostedUrl property
     * @return string|null
    */
    public function getHostedUrl(): ?string {
        return $this->hostedUrl;
    }

    /**
     * Gets the orgId property value. The orgId property
     * @return string|null
    */
    public function getOrgId(): ?string {
        return $this->orgId;
    }

    /**
     * Gets the snippet property value. The snippet property
     * @return string|null
    */
    public function getSnippet(): ?string {
        return $this->snippet;
    }

    /**
     * Gets the widgetPublicKey property value. The widgetPublicKey property
     * @return string|null
    */
    public function getWidgetPublicKey(): ?string {
        return $this->widgetPublicKey;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('appUrl', $this->getAppUrl());
        $writer->writeStringValue('hostedUrl', $this->getHostedUrl());
        $writer->writeStringValue('orgId', $this->getOrgId());
        $writer->writeStringValue('snippet', $this->getSnippet());
        $writer->writeStringValue('widgetPublicKey', $this->getWidgetPublicKey());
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
     * Sets the appUrl property value. The appUrl property
     * @param string|null $value Value to set for the appUrl property.
    */
    public function setAppUrl(?string $value): void {
        $this->appUrl = $value;
    }

    /**
     * Sets the hostedUrl property value. The hostedUrl property
     * @param string|null $value Value to set for the hostedUrl property.
    */
    public function setHostedUrl(?string $value): void {
        $this->hostedUrl = $value;
    }

    /**
     * Sets the orgId property value. The orgId property
     * @param string|null $value Value to set for the orgId property.
    */
    public function setOrgId(?string $value): void {
        $this->orgId = $value;
    }

    /**
     * Sets the snippet property value. The snippet property
     * @param string|null $value Value to set for the snippet property.
    */
    public function setSnippet(?string $value): void {
        $this->snippet = $value;
    }

    /**
     * Sets the widgetPublicKey property value. The widgetPublicKey property
     * @param string|null $value Value to set for the widgetPublicKey property.
    */
    public function setWidgetPublicKey(?string $value): void {
        $this->widgetPublicKey = $value;
    }

}
