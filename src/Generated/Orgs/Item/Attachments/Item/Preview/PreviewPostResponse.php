<?php

namespace Tillor\Generated\Orgs\Item\Attachments\Item\Preview;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdByName The createdByName property
    */
    private ?string $createdByName = null;
    
    /**
     * @var PreviewPostResponse_kind|null $kind The kind property
    */
    private ?PreviewPostResponse_kind $kind = null;
    
    /**
     * @var PreviewPostResponse_status|null $status The status property
    */
    private ?PreviewPostResponse_status $status = null;
    
    /**
     * @var string|null $url Signed URL of the browser-renderable rendition
    */
    private ?string $url = null;
    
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
     * @return string|null
    */
    public function getCreatedByName(): ?string {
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
            'createdByName' => fn(ParseNode $n) => $o->setCreatedByName($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(PreviewPostResponse_kind::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PreviewPostResponse_status::class)),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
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
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdByName', $this->getCreatedByName());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdByName property value. The createdByName property
     * @param string|null $value Value to set for the createdByName property.
    */
    public function setCreatedByName(?string $value): void {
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
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
