<?php

namespace Tillor\Generated\Orgs\Item\Attachments\Item\Preview;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewPostResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var PreviewPostResponse_createdByName|null $createdByName The createdByName property
    */
    private ?PreviewPostResponse_createdByName $createdByName = null;
    
    /**
     * @var PreviewPostResponse_kind|null $kind The kind property
    */
    private ?PreviewPostResponse_kind $kind = null;
    
    /**
     * @var PreviewPostResponse_status|null $status The status property
    */
    private ?PreviewPostResponse_status $status = null;
    
    /**
     * @var PreviewPostResponse_url|null $url Signed URL of the browser-renderable rendition
    */
    private ?PreviewPostResponse_url $url = null;
    
    /**
     * Instantiates a new PreviewPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewPostResponse {
        return new PreviewPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdByName property value. The createdByName property
     * @return PreviewPostResponse_createdByName|null
    */
    public function getCreatedByName(): ?PreviewPostResponse_createdByName {
        return $this->createdByName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdByName' => fn(ParseNode $n) => $o->setCreatedByName($n->getObjectValue([PreviewPostResponse_createdByName::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getObjectValue([PreviewPostResponse_kind::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PreviewPostResponse_status::class)),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getObjectValue([PreviewPostResponse_url::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return PreviewPostResponse_kind|null
    */
    public function getKind(): ?PreviewPostResponse_kind {
        return $this->kind;
    }

    /**
     * Gets the status property value. The status property
     * @return PreviewPostResponse_status|null
    */
    public function getStatus(): ?PreviewPostResponse_status {
        return $this->status;
    }

    /**
     * Gets the url property value. Signed URL of the browser-renderable rendition
     * @return PreviewPostResponse_url|null
    */
    public function getUrl(): ?PreviewPostResponse_url {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('createdByName', $this->getCreatedByName());
        $writer->writeObjectValue('kind', $this->getKind());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdByName property value. The createdByName property
     * @param PreviewPostResponse_createdByName|null $value Value to set for the createdByName property.
    */
    public function setCreatedByName(?PreviewPostResponse_createdByName $value): void {
        $this->createdByName = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param PreviewPostResponse_kind|null $value Value to set for the kind property.
    */
    public function setKind(?PreviewPostResponse_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PreviewPostResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?PreviewPostResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the url property value. Signed URL of the browser-renderable rendition
     * @param PreviewPostResponse_url|null $value Value to set for the url property.
    */
    public function setUrl(?PreviewPostResponse_url $value): void {
        $this->url = $value;
    }

}
