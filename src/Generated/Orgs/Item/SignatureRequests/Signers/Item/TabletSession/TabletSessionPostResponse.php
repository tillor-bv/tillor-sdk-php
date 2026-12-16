<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Signers\Item\TabletSession;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TabletSessionPostResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $requestTitle The requestTitle property
    */
    private ?string $requestTitle = null;
    
    /**
     * @var string|null $signerName The signerName property
    */
    private ?string $signerName = null;
    
    /**
     * @var TabletSessionPostResponse_signerRole|null $signerRole The signerRole property
    */
    private ?TabletSessionPostResponse_signerRole $signerRole = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new TabletSessionPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TabletSessionPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TabletSessionPostResponse {
        return new TabletSessionPostResponse();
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
            'requestTitle' => fn(ParseNode $n) => $o->setRequestTitle($n->getStringValue()),
            'signerName' => fn(ParseNode $n) => $o->setSignerName($n->getStringValue()),
            'signerRole' => fn(ParseNode $n) => $o->setSignerRole($n->getObjectValue([TabletSessionPostResponse_signerRole::class, 'createFromDiscriminatorValue'])),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the requestTitle property value. The requestTitle property
     * @return string|null
    */
    public function getRequestTitle(): ?string {
        return $this->requestTitle;
    }

    /**
     * Gets the signerName property value. The signerName property
     * @return string|null
    */
    public function getSignerName(): ?string {
        return $this->signerName;
    }

    /**
     * Gets the signerRole property value. The signerRole property
     * @return TabletSessionPostResponse_signerRole|null
    */
    public function getSignerRole(): ?TabletSessionPostResponse_signerRole {
        return $this->signerRole;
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
        $writer->writeStringValue('requestTitle', $this->getRequestTitle());
        $writer->writeStringValue('signerName', $this->getSignerName());
        $writer->writeObjectValue('signerRole', $this->getSignerRole());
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
     * Sets the requestTitle property value. The requestTitle property
     * @param string|null $value Value to set for the requestTitle property.
    */
    public function setRequestTitle(?string $value): void {
        $this->requestTitle = $value;
    }

    /**
     * Sets the signerName property value. The signerName property
     * @param string|null $value Value to set for the signerName property.
    */
    public function setSignerName(?string $value): void {
        $this->signerName = $value;
    }

    /**
     * Sets the signerRole property value. The signerRole property
     * @param TabletSessionPostResponse_signerRole|null $value Value to set for the signerRole property.
    */
    public function setSignerRole(?TabletSessionPostResponse_signerRole $value): void {
        $this->signerRole = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
